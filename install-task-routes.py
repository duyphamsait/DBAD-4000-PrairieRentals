from pathlib import Path
p=Path('routes/web.php')
s=p.read_text()
anchor="Route::get('/', [YardController::class, 'dashboard'])->name('dashboard');"
assert s.count(anchor)==1, 'Expected Yard dashboard route not found; no changes made.'
if "name('tasks.apply')" not in s:
    s=s.replace(anchor,anchor+"\n    Route::post('/tasks/priority', [\\App\\Http\\Controllers\\YardTaskController::class, 'apply'])->name('tasks.apply');\n    Route::post('/tasks/undo', [\\App\\Http\\Controllers\\YardTaskController::class, 'undo'])->name('tasks.undo');")
    p.write_text(s)
