<?php
namespace App\Http\Controllers;

use App\Services\InspectionDraftStore;
use App\Services\GuidedInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class InspectionDraftController extends Controller
{
    private function staff(Request $r): string { return (string)$r->session()->get('demo_staff.email'); }
    private function publicDraft(?array $draft,string $ref): array
    {
        if (!$draft) return ['draft'=>null];
        foreach($draft['photos'] as &$group) foreach($group as &$photo) {
            $photo=['id'=>$photo['id'],'name'=>$photo['name'],'url'=>route('yard.draft.photo',[$ref,$photo['id']])];
        }
        return ['draft'=>$draft];
    }
    public function show(Request $r,string $reference,InspectionDraftStore $store) { return response()->json($this->publicDraft($store->load($reference,$this->staff($r),true),$reference))->header('Cache-Control','no-store'); }
    public function save(Request $r,string $reference,InspectionDraftStore $store)
    {
        $rules=['revision'=>['nullable','uuid'],'step'=>['required','integer','between:0,5'],'values'=>['required','array:odometer,fuel_level,notes,guided_areas'],'values.odometer'=>['nullable','string','max:30'],'values.fuel_level'=>['nullable',Rule::in(['empty','quarter','half','three_quarter','full','electric'])],'values.notes'=>['nullable','string','max:1000'],'values.guided_areas'=>['nullable','array:front,driver,passenger,rear,interior'],'photos'=>['nullable','array:front,driver,passenger,rear,interior'],'remove'=>['nullable','array','max:5'],'remove.*'=>[Rule::in(array_keys(GuidedInspection::AREAS))]];
        foreach(GuidedInspection::AREAS as $key=>$area){
            $p='values.guided_areas.'.$key;
            $rules[$p]=['nullable','array:condition,item,severity,description,notes'];
            $rules[$p.'.condition']=['nullable',Rule::in(['Good','Damaged'])];
            $rules[$p.'.item']=['nullable',Rule::in($area['items'])];
            $rules[$p.'.severity']=['nullable',Rule::in(['minor','moderate','major'])];
            $rules[$p.'.notes']=['nullable','string','max:1000'];
            $rules[$p.'.description']=['nullable','string','max:500'];
            $rules['photos.'.$key]=['nullable','array','max:2'];$rules['photos.'.$key.'.*']=['image','mimes:jpeg,jpg,png,webp','max:5120'];
        }
        // Multipart JSON keeps partial input (including empty fields) distinct from final validation.
        $snapshot = json_decode((string)$r->input('snapshot'),true);
        if (is_array($snapshot)) {
            array_walk_recursive($snapshot, static function (&$value): void { if ($value === '') $value = null; });
        }
        $r->merge(['values'=>$snapshot]);
        $v=$r->validate($rules);
        return response()->json($this->publicDraft($store->save($reference,$this->staff($r),$v['revision']??'',$v['values'],(int)$v['step'],$r->file('photos',[]),$v['remove']??[]),$reference))->header('Cache-Control','no-store');
    }
    public function destroy(Request $r,string $reference,InspectionDraftStore $store) { $v=$r->validate(['revision'=>['required','uuid']]);$store->discard($reference,$this->staff($r),$v['revision']);return response()->json(['ok'=>true]); }
    public function photo(Request $r,string $reference,string $photo,InspectionDraftStore $store) { $response = $store->evidence($reference,$this->staff($r),$photo);
        $response->headers->set('Cache-Control', 'private, no-store');
        return $response; }
}
