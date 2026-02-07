<?php
Route::get('/admin/clear-cache', function () {
    Artisan::call('optimize:clear');
    
    return 'Cache cleared!';
});
