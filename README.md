# Mtl-Player

Mtl-Player is a PHP/HTML5 web player for radio shows or other long recordings: it plays the audio files of a directory and, for each show, displays its cover and a clickable list of its songs.

It is a modified version of [**Noctifer Music**](https://github.com/lrkrol/Noctifer-Music) 0.7.5 by **Laurens R. Krol**, who wrote the player it is built on. It was adapted by Jean Lalonde for the shows of the webradio *Musique de Montréal*.

The [original documentation](./docs/README.md) describes the features inherited from Noctifer Music: folder browsing, playlist, shuffle, keyboard shortcuts, swipes and themes. The first commit of this repository is the original version, so the changes can be compared.


## What is different from Noctifer Music

Noctifer Music is made for music libraries where each file is one song. The main purpose of Mtl-Player is to play **shows**: single MP3 files, often an hour or longer, that contain several songs or sections. Each show can have a list of time markers (cue points) giving the start time of its songs or sections. The player uses these markers to show what is playing and to move around inside the show, without splitting the file.

The main changes are:

* **Song list**: the songs or sections of a show are listed under the player with their start time. Click one to go to it; the current one is highlighted.
* **Now playing**: the title and date of the show, the current song, its artist and album are displayed and follow the playback.
* **Show cover**: displayed beside the player.
* **Navigation buttons**: previous/next show and previous/next song.
* **Passwords**: stored as hashes in a separate file, and also required to play a direct link to a song (`?play=`). The audio files themselves are not protected: anyone who knows the address of a file can download it.
* **File names**: names stored on the server in Windows-1252/Latin-1 are supported.
* **Hidden directories**: directories starting with an underscore are not listed.
* **Missing files** are skipped when going to the next or previous file.

Some texts, such as the dates of the shows, are in French.


## Installation

PHP 7 or higher is recommended.

1. Copy the files to a directory of your web server, with your audio files in the same directory or in its subdirectories.
2. Copy `auth-config-sample.php` to `auth-config.php`. Add the hash of your password to it, or set `usepassword` to `false`. To get a hash:

   ```
   php -r "echo password_hash( 'the password', PASSWORD_DEFAULT );"
   ```

3. Optional: copy `index-data-sample.php` to `index-data.php` and enter your shows, with the start time of their songs or sections.
4. Optional: add the covers in a `covers` directory, as `<show number>.jpg` (250x250 pixels).

A show is recognised by the number following `-mtl-` in its file name, for example `20260101-mtl-001-Sample show.mp3` for show 1. To use another prefix, change the pattern in the function `getShow()` of `index.php`. Files without a show number are played as in Noctifer Music.

The other settings are at the beginning of `index.php`.


## License

GNU General Public License, version 3 or later: see [LICENSE](./LICENSE).

* Noctifer Music: Copyright 2019, 2022, 2023 Laurens R. Krol
* Modifications: Copyright 2026 Jean Lalonde
* Metadata is read with [getID3](https://github.com/JamesHeinrich/getID3) by James Heinrich.
