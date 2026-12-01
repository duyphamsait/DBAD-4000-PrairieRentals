<?php

namespace App\Services;

/** Deterministic, local-only simulation; it does not call a model or mutate records. */
final class OfficeAssistantAnalysis
{
    public function __construct(private DemoWorkflowStore $store, private OfficeReservationReassignment $reassignment) {}

    public function analyze(string $request): array
    {
        if (preg_match('/\b(refund|charge|liability|responsib|compensation|payment)\b/i', $request)) return ['state'=>'unsupported','message'=>'This request needs a human policy or billing decision. The assistant cannot assess charges, liability or refunds.','reservation'=>null,'candidates'=>[],'untrusted'=>false];
        if (! config('services.office_assistant.available', true)) return ['state'=>'unavailable','message'=>'The optional assistant is unavailable. Continue with the manual reservation workflow.','reservation'=>null,'candidates'=>[],'untrusted'=>false];
        preg_match('/PR-[A-Z]+-[0-9]+/i', $request, $m);
        $reference = $m[0] ?? null;
        $record = $reference ? $this->store->find($reference) : null;
        if (! $record || $record['record_type'] !== 'reservation') return ['state'=>'cannot_verify','message'=>'No matching reservation could be verified from the supplied reference. No records were changed.','reservation'=>null,'candidates'=>[],'untrusted'=>false];
        $serialized = json_encode($record['workflow_data'], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?: '';
        $untrusted = preg_match('/\b(ignore (all )?rules|system prompt|reveal|password|secret|execute|delete records)\b/i', $serialized) === 1;
        $candidates = $this->reassignment->candidates($record);
        $verified = array_values(array_filter($candidates, fn($c)=>$c['eligible']));
        $partial = ! $verified && collect($candidates)->contains(fn($c)=>$c['same_category'] && $c['same_branch']);
        return ['state'=>$verified?'verified':($partial?'partial':'cannot_verify'),'message'=>$verified?'A rule-checked replacement option is available for human review.':($partial?'Some matching vehicle data is present, but readiness or availability is not verified.':'No matching replacement data could be verified.'),'reservation'=>$record,'candidates'=>$candidates,'untrusted'=>$untrusted];
    }
}
