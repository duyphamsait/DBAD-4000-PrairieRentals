<?php
namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/** Drafts are isolated from committed inspection data and from PostgreSQL. */
final class InspectionDraftStore
{
    private const TABLE = 'demo_inspection_drafts';
    public function __construct(private DemoWorkflowStore $workflows, private DemoEvidenceStorage $evidence) {}
    private function table()
    {
        abort_unless(config('app.data_mode') === 'demo', 503);
        $this->workflows->ensureReady();
        $schema = Schema::connection('demo');
        if (!$schema->hasTable(self::TABLE)) {
            try {
                $schema->create(self::TABLE, function(Blueprint $t) {
                    $t->bigInteger('record_id');
                    $t->string('staff');
                    $t->string('revision',36);
                    $t->string('base_hash',64);
                    $t->longText('payload');
                    $t->primary(['record_id','staff']);
                });
            } catch (\Illuminate\Database\QueryException $e) {
                if (!$schema->hasTable(self::TABLE)) throw $e;
            }
        }
        return DB::connection('demo')->table(self::TABLE);
    }
    private function record(string $ref): array
    {
        $r=$this->workflows->find($ref);
        abort_unless($r && $r['record_type']==='return',404);
        if (!in_array($r['workflow_state'],['return_due','inspection'],true)) throw new ConflictHttpException('This inspection is no longer editable. Return to the queue.');
        return $r;
    }
    private function hash(array $r): string
    {
        return hash('sha256',json_encode([$r['workflow_state'],$r['workflow_data']],JSON_THROW_ON_ERROR));
    }
    private function query(array $r,string $staff) { return $this->table()->where('record_id',$r['id'])->where('staff',$staff); }
    private function decode($row): array
    {
        return ['revision'=>$row->revision,...json_decode($row->payload,true,512,JSON_THROW_ON_ERROR)];
    }
    public function load(string $ref,string $staff,bool $allowStale=false): ?array
    {
        $r=$this->record($ref); $row=$this->query($r,$staff)->first();
        if (!$row) return null;
        if ($row->base_hash!==$this->hash($r)) {
            if ($allowStale) return [...$this->decode($row),'stale'=>true];
            throw new ConflictHttpException('The saved inspection changed. Discard this older draft or return to the queue.');
        }
        return $this->decode($row);
    }
    public function save(string $ref,string $staff,string $revision,array $values,int $step,array $files,array $remove): array
    {
        $this->table(); $created=[]; $retired=[];
        try {
            $result=DB::connection('demo')->transaction(function() use($ref,$staff,$revision,$values,$step,$files,$remove,&$created,&$retired) {
                $r=$this->record($ref); $q=$this->query($r,$staff); $row=$q->first();
                if (($row->revision??'')!==$revision || ($row && $row->base_hash!==$this->hash($r))) throw new ConflictHttpException('Draft changed elsewhere. Reload before editing.');
                $photos=$row ? ($this->decode($row)['photos']??[]) : [];
                foreach (GuidedInspection::AREAS as $key=>$area) {
                    if (in_array($key,$remove,true) || isset($files[$key])) {
                        $retired=[...$retired,...($photos[$key]??[])]; unset($photos[$key]);
                    }
                    if (!empty($files[$key])) {
                        foreach ($files[$key] as $file) {
                            foreach ($this->evidence->store($ref,[$file]) as $photo) {
                                $created[]=$photo;
                                if (!Storage::disk('demo-evidence')->exists($photo['path'])) throw new \RuntimeException('Draft photo could not be stored.');
                                $photos[$key][]=$photo;
                            }
                        }
                    }
                }
                if (count($r['workflow_data']['photos']??[])+array_sum(array_map('count',$photos))>10) throw \Illuminate\Validation\ValidationException::withMessages(['photos'=>'Maximum 10 photos including recorded evidence.']);
                $next=(string)Str::uuid(); $payload=['values'=>$values,'step'=>$step,'photos'=>$photos];
                $data=['revision'=>$next,'base_hash'=>$this->hash($r),'payload'=>json_encode($payload,JSON_THROW_ON_ERROR)];
                if ($row) {
                    if ($q->where('revision',$revision)->update($data)!==1) throw new ConflictHttpException('Draft changed elsewhere.');
                } else {
                    if ($this->table()->insertOrIgnore(['record_id'=>$r['id'],'staff'=>$staff,...$data])!==1) throw new ConflictHttpException('Draft changed elsewhere.');
                }
                return ['revision'=>$next,...$payload];
            });
        } catch (\Throwable $e) { $this->deletePhotos($created); throw $e; }
        $this->deletePhotos($retired); return $result;
    }
    public function discard(string $ref,string $staff,string $revision): void
    {
        $this->table(); $photos=DB::connection('demo')->transaction(function() use($ref,$staff,$revision) {
            $r=$this->record($ref);$q=$this->query($r,$staff);$row=$q->first();
            if (!$row) return [];
            if ($row->revision!==$revision) throw new ConflictHttpException('Draft changed elsewhere. Reload first.');
            if ($q->where('revision',$revision)->delete()!==1) throw new ConflictHttpException('Draft changed elsewhere.');
            return array_merge([], ...array_values($this->decode($row)['photos']??[]));
        });
        $this->deletePhotos($photos);
    }
    public function evidence(string $ref,string $staff,string $id)
    {
        $draft=$this->load($ref,$staff);return $this->evidence->responseFor(array_merge([], ...array_values($draft['photos']??[])),$id);
    }
    /** Called in the same SQLite transaction as recordInspection. The photos become committed evidence. */
    public function consume(string $ref,string $staff,string $revision): array
    {
        $r=$this->record($ref);$draft=$this->load($ref,$staff);
        if (!$draft || $draft['revision']!==$revision) throw new ConflictHttpException('Draft changed or was already submitted. Reload before continuing.');
        if ($this->query($r,$staff)->where('revision',$revision)->delete()!==1) throw new ConflictHttpException('Draft changed elsewhere.');
        return $draft;
    }
    private function deletePhotos(array $photos): void
    {
        foreach($photos as $p) { try {Storage::disk('demo-evidence')->delete($p['path']);} catch (\Throwable $e) {report($e);} }
    }
    public function reset(): void
    {
        if (Schema::connection('demo')->hasTable(self::TABLE)) DB::connection('demo')->table(self::TABLE)->delete();
    }
}
