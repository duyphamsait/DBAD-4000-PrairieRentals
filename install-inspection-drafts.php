<?php
$file=__DIR__.'/routes/web.php';$s=file_get_contents($file);$line="    require __DIR__.'/yard-inspection-drafts.php';";
if(str_contains($s,$line)){echo "Draft routes already installed.\n";exit;}
$anchor="Route::prefix('yard')->name('yard.')->middleware('yard')->group(function (): void {";
if(substr_count($s,$anchor)!==1){fwrite(STDERR,"Yard route group not recognized. No changes made.\n");exit(1);}
$updated=str_replace($anchor,$anchor."\n".$line,$s);
if(file_put_contents($file,$updated,LOCK_EX)===false){exit(1);}echo "Draft routes installed in existing Yard group.\n";
