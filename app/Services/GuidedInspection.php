<?php
namespace App\Services;

final class GuidedInspection
{
    public const AREAS = [
        'front' => ['title'=>'Front exterior','instruction'=>'Stand in front of the vehicle. Include the bumper, hood, windshield and headlights.','items'=>[0,1,2]],
        'driver' => ['title'=>'Driver side','instruction'=>'Capture the entire driver side, including doors, mirrors, windows and wheels.','items'=>[0,1,2,3]],
        'passenger' => ['title'=>'Passenger side','instruction'=>'Capture the entire passenger side, including doors, mirrors, windows and wheels.','items'=>[0,1,2,3]],
        'rear' => ['title'=>'Rear exterior','instruction'=>'Stand behind the vehicle. Include the rear bumper, lights and rear window.','items'=>[0,1,2]],
        'interior' => ['title'=>'Interior','instruction'=>'Open a passenger door and capture the seats and floor. Avoid personal belongings in the photo.','items'=>[4]],
    ];

    /** Convert explicitly reviewed areas to the existing 12-item demo contract. */
    public static function normalize(array $areas, array $previous): array
    {
        $checklist = array_fill(0, 12, 'Good');
        foreach ($previous['checklist'] ?? [] as $i => $value) {
            if (is_int($i) && $i >= 0 && $i < 12 && in_array($value, ['Good','Damaged'], true)) $checklist[$i] = $value;
        }
        // Preserve reports from older inspection versions which cannot be assigned to a guide.
        $legacy = array_key_exists('guided_areas', $previous)
            ? ($previous['guided_legacy_damages'] ?? []) : ($previous['damages'] ?? []);
        $legacyItems = $previous['guided_legacy_items'] ?? (array_key_exists('guided_areas', $previous) ? [] : array_keys(array_filter($previous['checklist'] ?? [], fn($v) => $v === 'Damaged')));
        $damages = $legacy;
        for ($i=0; $i<5; $i++) $checklist[$i] = in_array($i, $legacyItems, true) ? 'Damaged' : 'Good';
        foreach (self::AREAS as $key => $area) {
            $entry = $areas[$key];
            if ($entry['condition'] !== 'Damaged') continue;
            $item = (int) $entry['item'];
            $checklist[$item] = 'Damaged';
            $damages[] = ['location'=>$area['title'], 'severity'=>$entry['severity'], 'description'=>$entry['description'], 'area'=>$key];
        }
        return ['checklist'=>$checklist, 'damages'=>$damages, 'condition'=>($damages || in_array('Damaged',$checklist,true))?'damage':'clean', 'guided_areas'=>$areas, 'guided_legacy_damages'=>$legacy, 'guided_legacy_items'=>$legacyItems];
    }
}
