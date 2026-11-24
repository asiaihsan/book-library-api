<?php

/*
| Settings for our Book Library project.
*/
return [

    // E-mails of users who may open /docs/api outside the local environment.
    // Set in .env as a comma-separated list: API_DOCS_EMAILS=admin@library.test,teacher@uni.edu
    'docs_emails' => array_filter(array_map(
        'trim',
        explode(',', env('API_DOCS_EMAILS', 'admin@library.test'))
    )),

];
