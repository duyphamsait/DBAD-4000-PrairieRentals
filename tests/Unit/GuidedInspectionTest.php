<?php
namespace Tests\Unit;
use App\Services\GuidedInspection;
use PHPUnit\Framework\TestCase;
final class GuidedInspectionTest extends TestCase
{
    private function good(): array { return array_fill_keys(array_keys(GuidedInspection::AREAS), ['condition'=>'Good']); }
    public function test_clean_demo_returns_twelve_good_items(): void {
        $r=GuidedInspection::normalize($this->good(), []);
        self::assertSame(array_fill(0,12,'Good'),$r['checklist']);
        self::assertSame('clean',$r['condition']);
    }
    public function test_damage_in_one_side_is_not_erased_by_other_good_areas(): void {
        $a=$this->good();$a['driver']=['condition'=>'Damaged','item'=>3,'severity'=>'minor','description'=>'Scraped driver wheel'];
        $r=GuidedInspection::normalize($a,[]);
        self::assertSame('Damaged',$r['checklist'][3]);self::assertSame('damage',$r['condition']);self::assertSame('driver',$r['damages'][0]['area']);
    }
    public function test_legacy_damage_and_hidden_checklist_are_preserved(): void {
        $old=['checklist'=>array_replace(array_fill(0,12,'Good'),[11=>'Damaged']),'damages'=>[['location'=>'Existing damage','severity'=>'minor','description'=>'Recorded scuff']]];
        $r=GuidedInspection::normalize($this->good(),$old);
        self::assertSame('Damaged',$r['checklist'][11]);self::assertSame($old['damages'],$r['damages']);self::assertSame('damage',$r['condition']);
    }
    public function test_explicit_guided_edit_does_not_duplicate_damage(): void {
        $a=$this->good();$a['front']=['condition'=>'Damaged','item'=>0,'severity'=>'minor','description'=>'Front bumper scratch'];
        $r=GuidedInspection::normalize($a,[]);$r2=GuidedInspection::normalize($a,$r);
        self::assertCount(1,$r2['damages']);self::assertSame($r['checklist'],$r2['checklist']);
    }
}
