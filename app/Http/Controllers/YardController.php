<?php

namespace App\Http\Controllers;

use App\Services\DemoEvidenceStorage;
use App\Services\DemoWorkflowStore;
use App\Services\GuidedInspection;
use App\Services\InspectionDraftStore;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use App\Services\InvalidWorkflowTransition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Throwable;

final class YardController extends Controller
{
    private const CHECKLIST = ['Body panels', 'Windshield and windows', 'Mirrors and lights', 'Tires and wheels', 'Interior and seats', 'Dashboard and controls', 'Fuel or charge level', 'Odometer', 'Keys and accessories', 'Cleanliness', 'Safety equipment', 'Existing damage'];

    public function login(Request $request)
    {
        if (config('app.data_mode') !== 'demo') {
            abort(503, 'Demo Yard sign-in is not available in PostgreSQL read-only mode.');
        }

        return view('yard.login', ['account' => config('app.demo_yard'),'returnTo'=>$this->safeYardReturn($request->query('return'))]);
    }

    public function authenticate(Request $request, \App\Services\AdminDemoStore $accounts)
    {
        abort_unless(config('app.data_mode') === 'demo', 503, 'Yard sign-in is disabled in PostgreSQL read-only mode.');
        $credentials = $request->validate(['email' => ['required', 'email', 'max:254'], 'password' => ['required', 'string', 'max:200']]);
        $yard = config('app.demo_yard');
        if (! $accounts->authenticate($credentials['email'], $credentials['password'], 'yard_staff')) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'The Yard demo email or password is incorrect.']);
        }
        $request->session()->put('demo_staff', ['email' => mb_strtolower($credentials['email']), 'role' => 'yard_staff']);
        $request->session()->regenerate();

        return redirect()->to($this->safeYardReturn($request->input('return_to')) ?? route('yard.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('demo_staff');

        return redirect()->route('yard.login');
    }

    public function dashboard(DemoWorkflowStore $store)
    {
        $records = $store->returnQueue();

        return view('yard.dashboard', ['records' => $records, 'reinspections' => $store->reinspectionQueue(), 'history' => $store->history(), 'title' => 'Yard operations']);
    }

    public function queue(DemoWorkflowStore $store)
    {
        return view('yard.queue', ['records' => $store->returnQueue(), 'title' => 'Return queue']);
    }

    public function show(string $reference, DemoWorkflowStore $store)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'return', 404);

        $hasDraft = false;
        if (config('app.data_mode') === 'demo' && in_array($record['workflow_state'], ['return_due','inspection'], true)) {
            $hasDraft = app(InspectionDraftStore::class)->load($reference, (string)request()->session()->get('demo_staff.email'), true) !== null;
        }
        $panel = app(\App\Services\InspectionVehiclePanel::class)->build($record);
        $record['vehicle'] = $panel['vehicle'];
        $record['license_plate'] = $panel['license_plate'];
        $record['return_location'] = $panel['return_location'];
        $rawData = $record['workflow_data'] ?? [];
        $rawData['checkout_odometer'] = $panel['checkout_mileage'];
        $rawData['checkout_fuel'] = $panel['checkout_fuel_code'];
        $rawData['checkout_vehicle'] = $panel['vehicle'];
        $rawData['checkout_at'] = $panel['checkout_at'];
        $rawData['checkout_location'] = $panel['checkout_location'];
        $rawData['checkout_battery_percent'] = is_numeric($panel['checkout_level']) ? (int) $panel['checkout_level'] : null;
        $rawData['fuel_level'] = $panel['return_fuel_code'];
        $rawData['odometer'] = $panel['return_mileage'];
        $rawData['notes'] = app(\App\Services\InspectionVehiclePanel::class)->text($rawData['notes'] ?? null);
        $reviewDamages = [];
        foreach (is_array($rawData['damages'] ?? null) ? $rawData['damages'] : [] as $entry) {
            if (!is_array($entry)) continue;
            $reviewDamages[] = [
                'location' => app(\App\Services\InspectionVehiclePanel::class)->text($entry['location'] ?? $entry['area'] ?? null) ?: 'Vehicle area unavailable',
                'severity' => strtolower(app(\App\Services\InspectionVehiclePanel::class)->text($entry['severity'] ?? null)),
                'description' => app(\App\Services\InspectionVehiclePanel::class)->text($entry['description'] ?? null) ?: 'Description unavailable',
            ];
        }
        $reviewNotes = app(\App\Services\InspectionVehiclePanel::class)->text($rawData['notes'] ?? null);
        $rawData['reinspection_reason'] = app(\App\Services\InspectionVehiclePanel::class)->text($rawData['reinspection_reason'] ?? null);
        if (is_array($rawData['checklist'] ?? null)) $rawData['checklist'] = array_map(fn ($value) => app(\App\Services\InspectionVehiclePanel::class)->text($value) ?: '—', $rawData['checklist']);
        $rawData['damages'] = $reviewDamages;
        if (is_array($rawData['photos'] ?? null)) {
            $rawData['photos'] = array_values(array_filter(array_map(function ($photo) {
                if (!is_array($photo)) return null;
                $photo['id'] = app(\App\Services\InspectionVehiclePanel::class)->text($photo['id'] ?? null);
                $photo['name'] = app(\App\Services\InspectionVehiclePanel::class)->text($photo['name'] ?? null) ?: 'Inspection photo';
                return $photo['id'] !== '' ? $photo : null;
            }, $rawData['photos']), fn ($photo) => $photo !== null));
        }
        if (is_array($rawData['guided_areas'] ?? null)) foreach ($rawData['guided_areas'] as $area => $values) {
            if (!is_array($values)) { unset($rawData['guided_areas'][$area]); continue; }
            foreach (['condition','item','severity','description','notes'] as $key) if (array_key_exists($key, $values)) $rawData['guided_areas'][$area][$key] = app(\App\Services\InspectionVehiclePanel::class)->text($values[$key]);
        }
        $record['workflow_data'] = $rawData;
        return view(str_starts_with($record['workflow_state'], 'reinspection') ? 'yard.return-reinspection' : 'yard.return', ['record' => $record, 'panel' => $panel, 'reviewDamages' => $reviewDamages, 'reviewNotes' => $reviewNotes, 'checklist' => self::CHECKLIST, 'title' => 'Vehicle return','hasDraft'=>$hasDraft]);
    }

    public function inspect(Request $request, string $reference, DemoWorkflowStore $store, DemoEvidenceStorage $evidence)
    {
        if ($request->boolean('general_notes_only')) {
            abort_unless(config('app.data_mode') === 'demo', 403);
            $record = $store->find($reference);
            abort_unless($record && $record['record_type'] === 'return' && $record['workflow_state'] === 'inspection', 409);
            $staff = (string) $request->session()->get('demo_staff.email');
            $validated = $request->validate(['notes' => ['nullable', 'string', 'max:1000']]);
            if (app(InspectionDraftStore::class)->load($reference, $staff, true) !== null) {
                return redirect()->route('yard.return', $reference)->with('unavailable', 'Save or discard the active inspection draft before editing general notes.');
            }
            try {
                $store->recordInspection($reference, ['notes' => $validated['notes'] ?? null], $staff, true);
            } catch (InvalidWorkflowTransition $error) {
                return redirect()->route('yard.return', $reference)->with('unavailable', $error->getMessage());
            }
            return redirect()->route('yard.return', $reference)->with('status', 'General report notes saved.');
        }
        $demoWizard = config('app.data_mode') === 'demo' && $request->boolean('demo_wizard');
        $previous = $store->find($reference)['workflow_data'] ?? [];
        $guided = $demoWizard && $request->boolean('guided_inspection');
        $guidedData = [];
        if ($guided) {
            $rules = ['guided_areas'=>['required','array:front,driver,passenger,rear,interior'], 'guided_evidence'=>['nullable','array:front,driver,passenger,rear,interior']];
            foreach (GuidedInspection::AREAS as $key => $area) {
                $prefix = "guided_areas.$key";
                $rules[$prefix] = ['required','array:condition,item,severity,description,notes'];
                $rules[$prefix.'.condition'] = ['required', Rule::in(['Good','Damaged'])];
                $rules[$prefix.'.item'] = ['nullable', 'required_if:'.$prefix.'.condition,Damaged', Rule::in($area['items'])];
                $rules[$prefix.'.severity'] = ['nullable', 'required_if:'.$prefix.'.condition,Damaged', Rule::in(['minor','moderate','major'])];
                $rules[$prefix.'.description'] = ['nullable', 'required_if:'.$prefix.'.condition,Damaged', 'string','min:5','max:500'];
                $rules[$prefix.'.notes'] = ['nullable','string','max:1000'];
                $rules['guided_evidence.'.$key] = ['nullable','array','max:2'];
                $rules['guided_evidence.'.$key.'.*'] = ['image','mimes:jpeg,jpg,png,webp','max:5120'];
            }
            $answers = $request->validate($rules)['guided_areas'];
            foreach ($answers as &$answer) {
                if ($answer['condition'] === 'Good') $answer = ['condition'=>'Good','notes'=>$answer['notes'] ?? null];
            }
            unset($answer);
            $guidedData = GuidedInspection::normalize($answers, $previous);
            $request->merge(collect($guidedData)->only(['condition','checklist','damages'])->all());
        }
        if ($demoWizard) {
            $submitted = $request->input('checklist', []);
            if (is_array($submitted)) {
                $merged = [];
                foreach (self::CHECKLIST as $index => $item) {
                    $merged[$index] = $submitted[$index] ?? $previous['checklist'][$index] ?? 'Good';
                }
                $request->merge(['checklist' => $merged]);
            }
        }
        $validated = $request->validate([
            'condition' => ['required', Rule::in(['clean', 'damage'])],
            'odometer' => ['required', 'integer', 'min:0', 'max:2000000', function ($attribute, $value, $fail) use ($previous): void {
                if (isset($previous['checkout_odometer']) && is_numeric($previous['checkout_odometer']) && (int) $value < (int) $previous['checkout_odometer']) {
                    $fail('Return mileage must be at least '.number_format((int) $previous['checkout_odometer']).' km.');
                }
            }],
            'fuel_level' => ['required', Rule::in(['empty', 'quarter', 'half', 'three_quarter', 'full', 'electric'])],
            'checklist' => ['required', 'array', 'size:12'], 'checklist.*' => ['required', Rule::in(['Good', 'Damaged'])],
            'damages' => ['nullable', 'array', $guided ? 'max:20' : 'max:8'], 'damages.*.location' => ['required_with:damages.*.description', 'string', 'max:100'],
            'damages.*.severity' => ['required_with:damages.*.description', Rule::in(['minor', 'moderate', 'major'])],
            'damages.*.description' => ['required_with:damages.*.location', 'string', 'min:5', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'], 'evidence' => ['nullable', 'array', 'max:4'],
            'evidence.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);
        if ($validated['condition'] === 'clean' && in_array('Damaged', $validated['checklist'], true)) {
            return back()->withInput()->withErrors(['condition' => 'Choose Damage found when an inspection item is damaged.']);
        }
        $damages = array_values(array_filter($validated['damages'] ?? [], fn ($damage) => trim((string) ($damage['description'] ?? '')) !== ''));
        if ($validated['condition'] === 'clean' && $damages) {
            return back()->withInput()->withErrors(['condition' => 'Choose “Damage found” when adding a damage report.']);
        }
        if ($validated['condition'] === 'damage' && ! $damages) {
            return back()->withInput()->withErrors(['damages' => 'Add at least one damage description.']);
        }
        $draftRevision = $guided ? (string)$request->input('draft_revision','') : '';
        $staff = (string)$request->session()->get('demo_staff.email');
        $draftStore = app(InspectionDraftStore::class);
        $draftPhotos = [];
        if ($draftRevision !== '') {
            try {
                $draft = $draftStore->load($reference,$staff);
                if (!$draft || $draft['revision'] !== $draftRevision) throw new ConflictHttpException('Draft changed. Reload before submitting.');
                foreach ($draft['photos'] as $area => $files) foreach ($files as $photo) {
                    abort_unless(Storage::disk('demo-evidence')->exists($photo['path']), 409, 'Saved draft evidence is unavailable.');
                    $draftPhotos[] = [...$photo,'area'=>$area,'condition'=>$guidedData['guided_areas'][$area]['condition']];
                }
            } catch (ConflictHttpException $error) {
                return back()->withInput()->withErrors(['draft'=>$error->getMessage()]);
            }
        }
        $groups = $guided ? $request->file('guided_evidence', []) : [];
        if ($draftRevision !== '' && ($groups || $request->hasFile('evidence'))) return back()->withInput()->withErrors(['draft'=>'Save all selected photos to the draft before reviewing.']);
        if ($guided) {
            $counts = array_fill_keys(array_keys(GuidedInspection::AREAS), 0);
            foreach ([...($previous['photos'] ?? []), ...$draftPhotos] as $photo) {
                $area = $photo['area'] ?? '';
                if (isset($counts[$area]) && isset($photo['path']) && Storage::disk('demo-evidence')->exists($photo['path'])) $counts[$area]++;
            }
            foreach ($groups as $area => $files) $counts[$area] += count($files);
            $errors = [];
            foreach ($counts as $area => $count) {
                if ($count < 1 || $count > 2) $errors['guided_evidence.'.$area] = ucfirst($area).': provide one or two evidence photos.';
            }
            if ($errors) return back()->withInput()->withErrors($errors);
        }
        $newCount = count($draftPhotos) + count($request->file('evidence', [])) + array_sum(array_map('count', $groups));
        $photoLimit = $guided ? 10 : 4;
        if (count($previous['photos'] ?? []) + $newCount > $photoLimit) {
            return back()->withInput()->withErrors(['evidence' => "A maximum of $photoLimit evidence photos can be stored."]);
        }
        $storedPhotos = [];
        try {
            $storedPhotos = $evidence->store($reference, $request->file('evidence', []));
            foreach ($groups as $area => $files) {
                foreach ($evidence->store($reference, $files) as $photo) {
                    $photo['area'] = $area;
                    $photo['condition'] = $guidedData['guided_areas'][$area]['condition'];
                    $storedPhotos[] = $photo;
                }
            }
            $record = DB::connection('demo')->transaction(function () use ($draftRevision,$draftStore,$reference,$staff,$store,$validated,$damages,$storedPhotos,$draftPhotos,$demoWizard,$guided,$guidedData) {
            if ($draftRevision !== '') $draftStore->consume($reference,$staff,$draftRevision);
            return $store->recordInspection($reference, [
                'condition' => $validated['condition'], 'odometer' => (int) $validated['odometer'],
                'fuel_level' => $validated['fuel_level'], 'checklist' => $validated['checklist'],
                'damages' => $damages, 'notes' => $validated['notes'] ?? null,
                'photos' => [...($store->find($reference)['workflow_data']['photos'] ?? []), ...$storedPhotos, ...$draftPhotos],
                ...($demoWizard ? ['demo_checklist_defaults' => true] : []),
                ...($guided ? collect($guidedData)->only(['guided_areas','guided_legacy_damages','guided_legacy_items'])->all() : []),
            ], $staff, $demoWizard);
            });
        } catch (InvalidWorkflowTransition|ConflictHttpException $error) {
            try {$fresh=$store->find($reference);} catch(Throwable) {$fresh=null;}
            $this->deleteUnreferencedEvidence($storedPhotos,$fresh,$staff);
            if ($request->expectsJson()) return $this->submissionFailure($request,$reference,$store,$error,409,'conflict');
            return back()->withInput()->with('submission_feedback',['state'=>'error','code'=>'conflict','preserved'=>$this->inspectionPreserved($fresh,$staff)]);
        } catch (Throwable $error) {
            try {$fresh=$store->find($reference);} catch(Throwable) {$fresh=null;}
            $this->deleteUnreferencedEvidence($storedPhotos,$fresh,$staff);
            return $this->submissionFailure($request,$reference,$store,$error,500,'server');
        }

        if ($request->expectsJson()) return $this->submissionSuccess($request,$record,'Inspection saved. Review the checklist, then confirm the return.');
        return redirect()->route('yard.return', $reference)->with('status', 'Inspection saved. Review the checklist, then confirm the return.');
    }

    public function confirm(Request $request, string $reference, DemoWorkflowStore $store)
    {
        try {
            $record = DB::connection('demo')->transaction(function () use ($request,$reference,$store) {
                $staff=(string)$request->session()->get('demo_staff.email');
                $record=$store->confirmInspection($reference,$staff);
                if (config('app.data_mode')==='demo' && $request->boolean('demo_wizard') && $record['workflow_state']==='damage_review') $record=$store->sendToOffice($reference,$staff);
                return $record;
            });
        }
        catch (InvalidWorkflowTransition|ConflictHttpException $error) { return $this->submissionFailure($request,$reference,$store,$error,409,'conflict'); }
        catch (Throwable $error) { return $this->submissionFailure($request,$reference,$store,$error,500,'server'); }

        if ($request->expectsJson()) return $this->submissionSuccess($request,$record,'Inspection confirmed. Continue to submission.');
        return redirect()->route('yard.return', $reference)->with('status', 'Inspection confirmed. Continue to submission.');
    }

    public function sendToOffice(Request $request, string $reference, DemoWorkflowStore $store)
    {
        try { $record=$store->sendToOffice($reference, (string) $request->session()->get('demo_staff.email')); }
        catch (InvalidWorkflowTransition|ConflictHttpException $error) { return $this->submissionFailure($request,$reference,$store,$error,409,'conflict'); }
        catch (Throwable $error) { return $this->submissionFailure($request,$reference,$store,$error,500,'server'); }

        if ($request->expectsJson()) return $this->submissionSuccess($request,$record,'Damage review is ready for the Office assessment queue.');
        return redirect()->route('yard.return', $reference)->with('status', 'Damage review is ready for the Office assessment queue.');
    }

    public function finalize(Request $request, string $reference, DemoWorkflowStore $store)
    {
        try { $record = $store->completeSubmission($reference, (string) $request->session()->get('demo_staff.email')); }
        catch (InvalidWorkflowTransition|ConflictHttpException $error) { return $this->submissionFailure($request,$reference,$store,$error,409,'conflict'); }
        catch (Throwable $error) { return $this->submissionFailure($request,$reference,$store,$error,500,'server'); }

        if ($request->expectsJson()) return $this->submissionSuccess($request,$record,$record['workflow_state'] === 'sent_to_office' ? 'Return sent to Office.' : 'Clean return completed.');
        return redirect()->route('yard.return', $reference)->with('status', $record['workflow_state'] === 'sent_to_office' ? 'Return sent to Office.' : 'Clean return completed.');
    }

    public function reinspection(DemoWorkflowStore $store)
    {
        return view('yard.reinspection-queue', ['records' => $store->reinspectionQueue(), 'title' => 'Reinspection queue']);
    }

    public function startReinspection(Request $request, string $reference, DemoWorkflowStore $store)
    {
        try { $store->startReinspection($reference, (string) $request->session()->get('demo_staff.email')); }
        catch (InvalidWorkflowTransition $error) { return back()->with('unavailable', $error->getMessage()); }

        return redirect()->route('yard.return', $reference)->with('status', 'Reinspection started.');
    }

    public function submitReinspection(Request $request, string $reference, DemoWorkflowStore $store)
    {
        $result = $request->validate(['result' => ['required', Rule::in(['confirmed', 'not_confirmed', 'needs_follow_up'])], 'result_notes' => ['required', 'string', 'min:5', 'max:1000'], 'odometer' => ['required', 'integer', 'min:0', 'max:2000000'], 'fuel_level' => ['required', Rule::in(['empty', 'quarter', 'half', 'three_quarter', 'full', 'electric'])]]);
        try { $record = $store->submitReinspection($reference, $result, (string) $request->session()->get('demo_staff.email')); }
        catch (InvalidWorkflowTransition|ConflictHttpException $error) { return $this->submissionFailure($request,$reference,$store,$error,409,'conflict'); }
        catch (Throwable $error) { return $this->submissionFailure($request,$reference,$store,$error,500,'server'); }

        if ($request->expectsJson()) return $this->submissionSuccess($request,$record,'Reinspection result submitted.');
        return redirect()->route('yard.return', $reference)->with('status', 'Reinspection result submitted.');
    }

    public function submissionStatus(Request $request, string $reference, DemoWorkflowStore $store)
    {
        $record=$store->find($reference);
        abort_unless($record && $record['record_type']==='return',404);
        $state=$record['workflow_state'];
        $operation=(string)$request->query('operation','unknown');
        $completed=match($operation) {
            'finalize'=>($record['workflow_data']['submission_destination']??null)==='office' ? $state==='sent_to_office' : $state==='completed',
            'reinspection'=>$state==='reinspection_completed',
            default=>false,
        };
        $accepted=match($operation) {
            'inspection'=>$state==='inspection',
            'confirm'=>$state==='damage_review'||($state==='submitting'&&in_array($record['workflow_data']['submission_destination']??null,['office','completed'],true)),
            'office'=>$state==='submitting'||$state==='sent_to_office',
            default=>false,
        };
        $feedback=$state==='sent_to_office'
            ? ['title'=>'Report submitted successfully','description'=>'The inspection report has been sent to Office Staff for review.','message'=>'No further action is required from Yard Staff.','badge'=>'Pending decision']
            : ($state==='completed'
                ? ['title'=>'Return completed successfully','description'=>'The clean return was saved successfully.','message'=>'Vehicle preparation can continue.','badge'=>'Completed']
                : ['title'=>'Reinspection result submitted','description'=>'The reinspection result has been saved in the return history.','message'=>'No further action is required for this reinspection.','badge'=>'Completed']);
        return response()->json(['state'=>$state,'completed'=>$completed,'accepted'=>$accepted,'preserved'=>$this->inspectionPreserved($record,(string)$request->session()->get('demo_staff.email')),'redirect'=>route('yard.return',$reference),'feedback'=>$feedback])->header('Cache-Control','no-store');
    }

    private function submissionSuccess(Request $request,array $record,string $message)
    {
        $request->session()->flash('status',$message);
        $route=route('yard.return',$record['reference']);
        if ($request->expectsJson()) return response()->json(['ok'=>true,'state'=>$record['workflow_state'],'redirect'=>$route])->header('Cache-Control','no-store');
        return redirect()->to($route)->with('status',$message);
    }

    private function submissionFailure(Request $request,string $reference,DemoWorkflowStore $store,Throwable $error,int $status,string $code)
    {
        if ($status>=500) report($error);
        try {$record=$store->find($reference);} catch(Throwable $verificationError) { report($verificationError); $record=null; }
        if ($record && in_array($record['workflow_state'],['completed','sent_to_office','reinspection_completed'],true)) return $this->submissionSuccess($request,$record,'Submission confirmed.');
        $staff=(string)$request->session()->get('demo_staff.email');
        try {$preserved=$this->inspectionPreserved($record,$staff);} catch(Throwable $verificationError) { report($verificationError); $preserved=false; }
        if ($request->expectsJson()) return response()->json(['ok'=>false,'code'=>$code,'preserved'=>$preserved],$status)->header('Cache-Control','no-store');
        return redirect()->route('yard.return',$reference)->withInput()->with('submission_feedback',['state'=>'error','code'=>$code,'preserved'=>$preserved]);
    }

    private function inspectionPreserved(?array $record,string $staff): bool
    {
        if (!$record) return false;
        $data=$record['workflow_data']??[];
        $photos=$data['photos']??[];
        $complete=isset($data['odometer'],$data['fuel_level']) && array_key_exists('notes',$data) && is_array($data['checklist']??null) && is_array($data['damages']??null) && is_array($photos);
        if (is_array($data['guided_areas']??null)) $complete=$complete && count(array_intersect(['front','driver','passenger','rear','interior'],array_keys($data['guided_areas'])))===5;
        foreach($photos as $photo) if(!is_array($photo)||empty($photo['path'])||!Storage::disk('demo-evidence')->exists($photo['path'])) return false;
        if ($complete) return true;
        if (!Schema::connection('demo')->hasTable('demo_inspection_drafts')) return false;
        $draft=DB::connection('demo')->table('demo_inspection_drafts')->where('record_id',$record['id'])->where('staff',$staff)->first();
        if (!$draft) return false;
        $payload=json_decode($draft->payload,true); $values=$payload['values']??[];
        if (!isset($values['odometer'],$values['fuel_level'])||!array_key_exists('notes',$values)||!is_array($values['guided_areas']??null)) return false;
        foreach(($payload['photos']??[]) as $group) foreach($group as $photo) if(empty($photo['path'])||!Storage::disk('demo-evidence')->exists($photo['path'])) return false;
        return true;
    }

    private function deleteUnreferencedEvidence(array $photos,?array $record,string $staff): void
    {
        if (!$record) return;
        $ids=[];
        foreach(($record['workflow_data']['photos']??[]) as $photo) if(is_array($photo)) $ids[]=$photo['id']??null;
        if ($record) {
            try {$payload=Schema::connection('demo')->hasTable('demo_inspection_drafts') ? DB::connection('demo')->table('demo_inspection_drafts')->where('record_id',$record['id'])->where('staff',$staff)->value('payload') : null;} catch(Throwable) { return; }
            foreach((json_decode((string)$payload,true)['photos']??[]) as $group) foreach($group as $photo) if(is_array($photo)) $ids[]=$photo['id']??null;
        }
        foreach($photos as $photo) if(!in_array($photo['id']??null,$ids,true)&&!empty($photo['path'])) Storage::disk('demo-evidence')->delete($photo['path']);
    }

    private function safeYardReturn(mixed $path): ?string
    {
        if (!is_string($path) || !str_starts_with($path,'/yard/returns/') || str_starts_with($path,'//') || str_contains($path,"\\")) return null;
        $parts=parse_url($path);
        return is_array($parts) && empty($parts['host']) && !empty($parts['path']) && str_starts_with($parts['path'],'/yard/returns/') ? $path : null;
    }

    public function fleet(DemoWorkflowStore $store)
    {
        $records = $store->yardRecords();
        $fleet = collect($records)->unique('vehicle_id')->values()->all();

        return view('yard.fleet', ['records' => $fleet, 'title' => 'Fleet']);
    }

    public function vehicle(string $vehicle, DemoWorkflowStore $store)
    {
        $records = $store->forVehicle($vehicle);
        abort_if($records === [], 404);

        return view('yard.vehicle', ['record' => $records[0], 'history' => $records, 'title' => 'Fleet vehicle']);
    }

    public function photo(string $reference, string $photo, DemoWorkflowStore $store, DemoEvidenceStorage $evidence)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'return', 404);

        return $evidence->responseFor($record['workflow_data']['photos'] ?? [], $photo);
    }

    public function reset(DemoWorkflowStore $store)
    {
        abort_unless(config('app.data_mode') === 'demo', 404);
        $store->reset();

        return redirect()->route('yard.dashboard')->with('status', 'Shared demo workflow records were reset. The existing PostgreSQL database was not changed.');
    }
}
