<?php
// Password settings for index.php: copy this file to auth-config.php and edit the copy.
// auth-config.php is ignored by Git: never publish it.
return [
    // whether or not to ask for a password to access directory/playlist contents
    'usepassword' => true,

    // hashes of the allowed passwords (one or more); never write a password in clear here:
    // generate its hash with PHP, for example from the command line:
    //     php -r "echo password_hash( 'the password', PASSWORD_DEFAULT );"
    // and keep the single quotes around it, because it contains $ characters
    // (no password is accepted as long as this list is empty)
    'passwordhashes' => [
        // '$2y$10$...',
    ],
];
