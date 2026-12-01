<?php
namespace App\Console\Commands;
use App\Services\DemoCheckoutBackfill;
use Illuminate\Console\Command;
final class BackfillDemoCheckout extends Command
{
 protected $signature='demo:backfill-checkout {--dry-run : Report changes without writing}';
 protected $description='Safely backfill missing fictional checkout snapshots in the isolated SQLite demo store';
 public function handle(DemoCheckoutBackfill $backfill): int {
  $result=$backfill->run((bool)$this->option('dry-run'));
  $this->table(['Result','Count'],[['Updated '.((bool)$this->option('dry-run')?'(would be)':''),$result['updated']],['Already complete / preserved',$result['preserved']],['Draft rows preserved',$result['drafts_preserved']],['Missing demo references',count($result['missing'])],['Draft mileage needs correction',count($result['invalid_drafts'])]]);
  if($result['missing'])$this->warn('Missing: '.implode(', ',$result['missing']));
  if($result['invalid_drafts'])$this->warn('Existing draft mileage preserved; correct these records: '.implode(', ',array_unique($result['invalid_drafts'])));
  return self::SUCCESS;
 }
}
