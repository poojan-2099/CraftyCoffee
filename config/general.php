<?php

use craft\config\GeneralConfig;
use craft\helpers\App;

return GeneralConfig::create()
    // Set the default week start day
    ->defaultWeekStartDay(1)
    
    // Prevent generated URLs from including "index.php"
    ->omitScriptNameInUrls()
    
    // Preload Single entries as Twig variables
    ->preloadSingles()
    
    // Prevent user enumeration attacks
    ->preventUserEnumeration()
    
    // ADD THIS LINE HERE:
    ->cpTrigger(App::env('CP_TRIGGER') ?: 'ccadmin') 

    // Set the @webroot alias
    ->aliases([
        '@webroot' => dirname(__DIR__) . '/web',
    ])
;