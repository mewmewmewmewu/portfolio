<?php

return [

    'colors' => [
        'page'     => '#4B4780',  // desktop background
        'header'   => '#FFE4F9',  // window title bars
        'body'     => '#FFE4F9',  // window body
        'border'   => '#d9d9d9',  // thick grey frame
        'icon_box' => '#dbdbdb',  // grey box behind each header icon
        'outline'  => '#000000',  // inner + outer outline
        'text'     => '#402747',  // body text
    ],

    'site' => [
        'logo'  => 'assets/images/logo_Cropped.png',   // SMALL ICON ON THE LEFT OF THE HEADER BAR
        'title' => 'My Portfolio',
        'background' => 'assets/images/pageBG.png',
    ],

    'windows' => [
        [   // 1 – 4 bullets + picture
            'id' => 'w1', 'type' => 'bullets', 'class' => 'tall',
            'title'   => 'Info',
            'bullets' => ['Name: Raymond Paraiso', 'Pronouns: he/she', 'Age: 23', 'Birthday: November 07, 2003', 'Nationality: Filipino', 'Vibe/Traits: Chill, Ambivert, Observant, Creative, Funny ', 'Favorite Color: Pinks & Purples'],
            'image'   => 'assets/images/Profile.jpg',
        ],
        [   // 2 – 2 bullets, no picture
            'id' => 'w2', 'type' => 'bullets',
            'title'   => 'Talent & Hobbies',
            'bullets' => ['I consider drawing as both my talent and a hobby', 'I also love gaming mostly RPG games, because it gave me a lot of drawing references'],
        ],
        [   // 3 – 2 bullets, no picture
            'id' => 'w3', 'type' => 'bullets',
            'title'   => 'Education',
            'bullets' => ['Program: Bachelor of Multimedia Arts', 'Year/Section: 3rd Year/ BMMA3101'],
        ],
        [   // 4 – music player
            'id' => 'w4', 'type' => 'player', 'class' => 'wide',
            'title'  => 'Favorite Song & Artist',
            'image'  => 'assets/images/songphoto.jpg',
            'writer' => 'Kero Kero Bonito',
            'song'   => 'I\'d Rather Sleep',
            'audio'  => 'assets/audio/music.mp3',
            'counts' => ['like' => 420, 'comment' => 67, 'share' => 369, 'fav' => 69],  // starting numbers
        ],
        [   // 5 – full picture
            'id' => 'w5', 'type' => 'picture',
            'title' => 'Webcam',
            'image' => 'assets/images/Webcam.gif',
        ],
        [   // 6 – lyrics (last line is underlined automatically)
            'id' => 'w6', 'type' => 'lyrics',
            'title' => 'Favorite Song Lyrics',
            'lines' => ['I feel so funny these days', 'I\'d rather sleep than thay awake', 'Trees used to talk to me', 'Now I know what\'s real and what is fake'],
        ],
        [   // 7 – wide picture along the bottom
            'id' => 'w7', 'type' => 'picture', 'class' => 'wide',
            'title' => 'My Goal in 5 years',
            'image' => 'assets/images/Favs.jpg',
        ],
    ],

];
