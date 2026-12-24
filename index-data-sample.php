<?php
# Song lists of the shows: copy this file to index-data.php and edit the copy (optional).
# A show is recognised by the number following "-mtl-" in its file name: the show below
# is displayed when playing, for example, "20260101-mtl-001-Sample show.mp3".
# Its cover is covers/<number>.jpg (250x250 pixels), here covers/1.jpg (optional).
# Start times and lengths are in seconds; use null when a length or a start time is unknown
# (a song without a start time is listed, but cannot be clicked).
return array(
    1 => array(
        'title' => 'Sample show',
        'date' => '2026-01-01',
        'songs' => array(
            array( 'start' => 0, 'length' => 20, 'title' => 'First song', 'artist' => 'First artist', 'album' => 'First album', 'year' => '2024' ),
            array( 'start' => 30, 'length' => 20, 'title' => 'Second song', 'artist' => 'Second artist', 'album' => 'Second album', 'year' => '2025' ),
            array( 'start' => 50, 'length' => null, 'title' => 'Third song', 'artist' => 'Third artist', 'album' => '', 'year' => '' )
        )
    )
);
