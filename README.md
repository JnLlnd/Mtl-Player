# Mtl-Player

Mtl-Player is a PHP/HTML5 web player for radio shows or other long recordings: it plays the audio files of a directory and, for each show, displays its cover and a clickable list of its songs.

It is a modified version of [**Noctifer Music**](https://github.com/lrkrol/Noctifer-Music) 0.7.5 by **Laurens R. Krol**, who wrote the player it is built on. It was adapted by Jean Lalonde for the shows of the webradio *Musique de Montréal*.

The [original documentation](./docs/README.md) describes the features inherited from Noctifer Music: folder browsing, playlist, shuffle, keyboard shortcuts, swipes and themes. The first commit of this repository is the original version, so the changes can be compared.


## What is different from Noctifer Music

Noctifer Music is made for music libraries where each file is one song. The main purpose of Mtl-Player is to play **shows**: single MP3 files, often an hour or longer, that contain several songs or sections. Each show can have a list of time markers (cue points) giving the start time of its songs or sections. The player uses these markers to show what is playing and to move around inside the show, without splitting the file.

The main changes are:

* **Song list**: the songs or sections of a show are listed under the player with their start time. Click one to go to it; the current one is highlighted. When the length of the songs is known, the parts where the host speaks between them for more than 15 seconds are also listed, starting 10 seconds before the end of the previous song.
* **Now playing**: the title and date of the show, the current song, its artist and album are displayed and follow the playback, also on the lock screen of phones.
* **Show cover**: displayed beside the player.
* **Navigation buttons**: previous/next show, previous/next song, and back/forward 15 seconds.
* **Play the next show**: a box under the player, unchecked by default. When it is unchecked, the player stops at the end of the show.
* **Languages**: the texts of the interface are read from the files of the `lang` directory. Visitors choose the language in a list at the bottom of the page.
* **Play counter**: a play is counted when a visitor has listened to 5 minutes of a show, once per visit. The counts are shown on a statistics page, protected by the password.
* **Link to a directory**: `?folder=` opens the page in a directory.
* **Passwords**: stored as hashes in a separate file, and also required to play a direct link to a song (`?play=`). Once entered, the password is remembered for one year on the device, in a cookie that holds a token derived from the hash, not the password itself; changing the password in `auth-config.php` cancels these cookies. The audio files themselves are not protected: anyone who knows the address of a file can download it.
* **File names**: names stored on the server in Windows-1252/Latin-1 are supported.
* **Hidden directories**: directories starting with an underscore are not listed.
* **Missing files** are skipped when going to the next or previous file.


## Installation

PHP 7 or higher is recommended.

1. Copy the files to a directory of your web server, with your audio files in the same directory or in its subdirectories.
2. Copy `auth-config-sample.php` to `auth-config.php`. Add the hash of your password to it, or set `usepassword` to `false`. To get a hash:

   ```
   php -r "echo password_hash( 'the password', PASSWORD_DEFAULT );"
   ```

3. Optional: copy `index-data-sample.php` to `index-data.php` and enter your shows, with the start time of their songs or sections.
4. Optional: add the covers in a `covers` directory, as `<show number>.jpg` (250x250 pixels).

A show is recognised by the number following `-mtl-` in its file name, for example `20260101-mtl-001-Sample show.mp3` for show 1. To use another prefix, change the pattern in the function `getShowNumber()` of `index.php`. Files without a show number are played as in Noctifer Music.

The other settings are at the beginning of `index.php`, including `$defaultlanguage`, the language used until a visitor chooses another one.


## Languages

Each file of the `lang` directory is a language, listed under its file name, without `.txt`, in the list at the bottom of the page: `English.txt` and `Français.txt` are included. To add a language, copy `English.txt` under the name of the language, for example `Italiano.txt`, and translate the texts after the `=` signs. The files are in UTF-8.

Texts missing from a file are taken from `English.txt`. A text missing from both is shown as its key between brackets, for example `[stats_title]`: this happens when the language files are older than `index.php`.


## Addresses

* `?play=<file>` plays a file, for example `?play=Noel/20151220-mtl-30-Jour de Noël.mp3`.
* `?folder=<directory>` opens the page in a directory, for example `?folder=Noel`. It also works for the hidden directories, whose name starts with an underscore.
* `?stats` shows the statistics page: the number of plays of each show, with the dates of the first and last ones. Click the title of a column to sort the table. If `usepassword` is `false` in `auth-config.php`, this page is public.

The play counter is kept in `usage/plays.json`. The `usage` directory is created with the first play, with an `.htaccess` file that blocks reading it from the web on Apache servers; on other servers, block it in their configuration. Delete `plays.json` to reset the counter, for example after testing.


## Keyboard shortcuts

| Key | Action |
|---|---|
| Z / B | Previous / next show |
| Left / Right arrow | Previous / next song |
| Shift + Left / Right arrow | Back / forward 15 seconds |
| C | Play / pause |
| X | Play from the beginning |
| V | Stop |

On touch screens, swipe left or right on the song information, the song list or the file list to go to the next or previous song.


## License

GNU General Public License, version 3 or later: see [LICENSE](./LICENSE).

* Noctifer Music: Copyright 2019, 2022, 2023 Laurens R. Krol
* Modifications: Copyright 2026 Jean Lalonde
* Metadata is read with [getID3](https://github.com/JamesHeinrich/getID3) by James Heinrich.
