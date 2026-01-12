<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GamesTableSeeder extends Seeder
{
    // Popular games data
    protected $popularGames = [
        [
            'title' => 'The Witcher 3: Wild Hunt',
            'short_description' => 'An open world action RPG set in a fantasy universe.',
            'long_description' => 'The Witcher 3: Wild Hunt is a story-driven, next-generation open world role-playing game set in a visually stunning fantasy universe full of meaningful choices and impactful consequences.',
            'category_id' => 3,
            'main_story' => 50,
            'price' => 39.99,
            'developer_name' => 'CD Projekt Red',
        ],
        [
            'title' => 'Grand Theft Auto V',
            'short_description' => 'Open world action-adventure game set in Los Santos.',
            'long_description' => 'Grand Theft Auto V is an action-adventure game played from either a third-person or first-person perspective. Players complete missions—linear scenarios with set objectives—to progress through the story.',
            'category_id' => 1,
            'main_story' => 31,
            'price' => 29.99,
            'developer_name' => 'Rockstar Games',
        ],
        [
            'title' => 'Minecraft',
            'short_description' => 'Sandbox game that allows players to build with blocks.',
            'long_description' => 'Minecraft is a sandbox video game developed by Mojang. The game allows players to build with a variety of different blocks in a 3D procedurally generated world.',
            'category_id' => 5,
            'main_story' => 0,
            'price' => 26.95,
            'developer_name' => 'Mojang Studios',
        ],
        [
            'title' => 'Red Dead Redemption 2',
            'short_description' => 'Western-themed action-adventure game set in 1899.',
            'long_description' => 'Red Dead Redemption 2 is a western-themed action-adventure game. Set in 1899, it follows the story of outlaw Arthur Morgan, a member of the Van der Linde gang.',
            'category_id' => 2,
            'main_story' => 60,
            'price' => 59.99,
            'developer_name' => 'Rockstar Games',
        ],
        [
            'title' => 'Cyberpunk 2077',
            'short_description' => 'Open world RPG set in Night City.',
            'long_description' => 'Cyberpunk 2077 is an action role-playing video game developed and published by CD Projekt. The story takes place in Night City, an open world set in the Cyberpunk universe.',
            'category_id' => 3,
            'main_story' => 25,
            'price' => 49.99,
            'developer_name' => 'CD Projekt Red',
        ],
        [
            'title' => 'Elden Ring',
            'short_description' => 'Action RPG set in the Lands Between.',
            'long_description' => 'Elden Ring is an action role-playing game set in the Lands Between. Players control a customizable character on a journey to repair the Elden Ring and become the new Elden Lord.',
            'category_id' => 3,
            'main_story' => 50,
            'price' => 59.99,
            'developer_name' => 'FromSoftware',
        ],
        [
            'title' => 'Portal 2',
            'short_description' => 'Puzzle-platform game with portal gun mechanics.',
            'long_description' => 'Portal 2 is a puzzle-platform video game. The player controls Chell, who navigates through the Aperture Science Enrichment Center using the Aperture Science Handheld Portal Device.',
            'category_id' => 4,
            'main_story' => 8,
            'price' => 9.99,
            'developer_name' => 'Valve Corporation',
        ],
        [
            'title' => 'The Sims 4',
            'short_description' => 'Life simulation game where you control virtual people.',
            'long_description' => 'The Sims 4 is a social simulation game. The game allows players to create and control virtual people called Sims and manage their lives in various locations.',
            'category_id' => 5,
            'main_story' => 0,
            'price' => 39.99,
            'developer_name' => 'Maxis',
        ],
        [
            'title' => 'Civilization VI',
            'short_description' => 'Turn-based strategy game about building an empire.',
            'long_description' => 'Sid Meier\'s Civilization VI is a turn-based strategy 4X video game. Players lead a civilization from the Stone Age to the Information Age, going for one of several victory conditions.',
            'category_id' => 6,
            'main_story' => 0,
            'price' => 59.99,
            'developer_name' => 'Firaxis Games',
        ],
        [
            'title' => 'FIFA 23',
            'short_description' => 'Football simulation video game.',
            'long_description' => 'FIFA 23 is a football simulation video game. It features both men\'s and women\'s clubs, players, and leagues from around the world.',
            'category_id' => 7,
            'main_story' => 0,
            'price' => 69.99,
            'developer_name' => 'EA Sports',
        ],
        [
            'title' => 'Candy Crush Saga',
            'short_description' => 'Match-three puzzle game.',
            'long_description' => 'Candy Crush Saga is a free-to-play match-three puzzle video game. The game has hundreds of levels where players match candies to progress.',
            'category_id' => 8,
            'main_story' => 0,
            'price' => 0.00,
            'developer_name' => 'King',
        ],
        [
            'title' => 'God of War',
            'short_description' => 'Action-adventure game based on Norse mythology.',
            'long_description' => 'God of War is an action-adventure game. It shifts the series\' setting from Greek to Norse mythology and follows Kratos and his son Atreus on a journey.',
            'category_id' => 1,
            'main_story' => 20,
            'price' => 49.99,
            'developer_name' => 'Santa Monica Studio',
        ],
        [
            'title' => 'The Legend of Zelda: Breath of the Wild',
            'short_description' => 'Action-adventure game in the kingdom of Hyrule.',
            'long_description' => 'The Legend of Zelda: Breath of the Wild is an action-adventure game. Players control Link, who awakens from a hundred-year slumber to defeat Calamity Ganon.',
            'category_id' => 2,
            'main_story' => 50,
            'price' => 59.99,
            'developer_name' => 'Nintendo',
        ],
        [
            'title' => 'Dark Souls III',
            'short_description' => 'Action RPG known for its challenging gameplay.',
            'long_description' => 'Dark Souls III is an action role-playing game. The game is known for its high level of difficulty and intricate level design.',
            'category_id' => 3,
            'main_story' => 32,
            'price' => 59.99,
            'developer_name' => 'FromSoftware',
        ],
        [
            'title' => 'Tetris Effect',
            'short_description' => 'Puzzle game with mesmerizing audiovisual effects.',
            'long_description' => 'Tetris Effect is a puzzle video game. It combines the classic Tetris gameplay with stunning visuals, music, and sound effects that evolve as you play.',
            'category_id' => 4,
            'main_story' => 0,
            'price' => 39.99,
            'developer_name' => 'Monstars Inc.',
        ],
    ];

    // Additional games to reach 50
    protected $additionalGames = [
        ['Call of Duty: Modern Warfare', 1, 8, 59.99, 'Infinity Ward'],
        ['Assassin\'s Creed Valhalla', 2, 60, 59.99, 'Ubisoft Montreal'],
        ['Skyrim', 3, 35, 39.99, 'Bethesda Game Studios'],
        ['Monument Valley', 4, 2, 3.99, 'ustwo games'],
        ['Microsoft Flight Simulator', 5, 0, 69.99, 'Asobo Studio'],
        ['StarCraft II', 6, 25, 39.99, 'Blizzard Entertainment'],
        ['NBA 2K23', 7, 0, 69.99, 'Visual Concepts'],
        ['Among Us', 8, 0, 4.99, 'InnerSloth'],
        ['Doom Eternal', 1, 14, 39.99, 'id Software'],
        ['Hollow Knight', 2, 40, 14.99, 'Team Cherry'],
        ['Divinity: Original Sin 2', 3, 60, 44.99, 'Larian Studios'],
        ['The Witness', 4, 20, 39.99, 'Thekla, Inc.'],
        ['Cities: Skylines', 5, 0, 29.99, 'Colossal Order'],
        ['XCOM 2', 6, 33, 59.99, 'Firaxis Games'],
        ['Rocket League', 7, 0, 19.99, 'Psyonix'],
        ['Stardew Valley', 8, 50, 14.99, 'ConcernedApe'],
        ['Devil May Cry 5', 1, 15, 39.99, 'Capcom'],
        ['Uncharted 4: A Thief\'s End', 2, 15, 39.99, 'Naughty Dog'],
        ['Persona 5 Royal', 3, 100, 59.99, 'Atlus'],
        ['Baba Is You', 4, 20, 14.99, 'Hempuli'],
        ['Planet Zoo', 5, 0, 44.99, 'Frontier Developments'],
        ['Age of Empires IV', 6, 40, 59.99, 'Relic Entertainment'],
        ['Madden NFL 23', 7, 0, 69.99, 'EA Tiburon'],
        ['Fall Guys', 8, 0, 19.99, 'Mediatonic'],
        ['Sekiro: Shadows Die Twice', 1, 30, 59.99, 'FromSoftware'],
        ['Horizon Zero Dawn', 2, 30, 49.99, 'Guerrilla Games'],
        ['Mass Effect Legendary Edition', 3, 90, 59.99, 'BioWare'],
        ['Portal', 4, 3, 9.99, 'Valve Corporation'],
        ['Euro Truck Simulator 2', 5, 0, 19.99, 'SCS Software'],
        ['Total War: Warhammer III', 6, 35, 59.99, 'Creative Assembly'],
        ['F1 22', 7, 0, 59.99, 'Codemasters'],
        ['Plants vs. Zombies', 8, 0, 9.99, 'PopCap Games'],
        ['Resident Evil Village', 1, 10, 59.99, 'Capcom'],
        ['Shadow of the Colossus', 2, 8, 39.99, 'Team Ico'],
        ['Final Fantasy VII Remake', 3, 35, 69.99, 'Square Enix'],
        ['The Talos Principle', 4, 20, 39.99, 'Croteam'],
        ['Farming Simulator 22', 5, 0, 49.99, 'GIANTS Software'],
        ['Crusader Kings III', 6, 0, 49.99, 'Paradox Development Studio'],
        ['Tony Hawk\'s Pro Skater 1+2', 7, 0, 39.99, 'Vicarious Visions'],
    ];

    // Store developer users to avoid duplicates
    protected $developers = [];

    public function run()
    {
        // Create or get developer users
        $this->createDevelopers();
        
        // Combine all games
        $allGames = array_merge($this->popularGames, $this->formatAdditionalGames());
        
        // Create 50 games
        for ($i = 0; $i < 50; $i++) {
            if (isset($allGames[$i])) {
                $this->createGame($allGames[$i]);
            }
        }
    }

    protected function formatAdditionalGames()
    {
        $formatted = [];
        foreach ($this->additionalGames as $game) {
            $formatted[] = [
                'title' => $game[0],
                'short_description' => 'A popular ' . $this->getCategoryName($game[1]) . ' game loved by players worldwide.',
                'long_description' => $game[0] . ' is one of the most popular games in its genre, offering engaging gameplay, stunning visuals, and immersive storytelling that keeps players coming back for more.',
                'category_id' => $game[1],
                'main_story' => $game[2],
                'price' => $game[3],
                'developer_name' => $game[4],
            ];
        }
        return $formatted;
    }

    protected function getCategoryName($categoryId)
    {
        $categories = [
            1 => 'Action',
            2 => 'Adventure',
            3 => 'RPG',
            4 => 'Puzzle',
            5 => 'Simulation',
            6 => 'Strategy',
            7 => 'Sports',
            8 => 'Casual',
        ];
        
        return $categories[$categoryId] ?? 'Game';
    }

    protected function createDevelopers()
    {
        $developerNames = [];
        
        // Collect all developer names from games
        foreach ($this->popularGames as $game) {
            $developerNames[] = $game['developer_name'];
        }
        
        foreach ($this->additionalGames as $game) {
            $developerNames[] = $game[4];
        }
        
        $developerNames = array_unique($developerNames);
        
        foreach ($developerNames as $developerName) {
            $slug = Str::slug($developerName, '_');
            $email = strtolower($slug) . '@gamedev.com';
            
            $developer = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $developerName,
                    'password' => Hash::make('password123'),
                ]
            );
            
            // Assign developer role
            $developer->assignRole('developer');
            
            $this->developers[$developerName] = $developer->id;
        }
    }

    protected function createGame($gameData)
    {
        // Generate slug
        $slug = Str::slug(strtolower($gameData['title']), '_');
        
        // Get developer ID
        $developerId = $this->developers[$gameData['developer_name']] ?? 1;
        
        // Create game
        $game = Game::create([
            'title' => $gameData['title'],
            'image' => Str::slug(strtolower($gameData['title'])) . '.jpg',
            'short_description' => $gameData['short_description'],
            'long_description' => $gameData['long_description'],
            'category_id' => $gameData['category_id'],
            'game_server_url' => 'http://localhost:8000/game-server',
            'main_story' => $gameData['main_story'],
            'price' => $gameData['price'],
            'slug' => $slug,
            'developer_id' => $developerId,
            'status' => 'uploaded',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create game version
        $game->gameVersions()->create([
            'version_string' => $this->generateRandomVersion(),
            'file_path' => 'games/' . $slug . '/v' . mt_rand(1, 3) . '.' . mt_rand(0, 9) . '.' . mt_rand(0, 9) . '.zip',
            'file_size_bytes' => mt_rand(50000000, 5000000000), // 50MB to 5GB
            'auto_check_status' => 'ok',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create tasks for the game
        $this->createTasksForGame($game);
    }

    protected function generateRandomVersion()
    {
        $major = mt_rand(1, 3);
        $minor = mt_rand(0, 9);
        $patch = mt_rand(0, 99);
        
        return "{$major}.{$minor}.{$patch}";
    }

    protected function createTasksForGame($game)
    {
        $tasksToInsert = [];
        $numberOfTasks = mt_rand(1, 10);
        
        $taskTemplates = [
            ['Complete the tutorial', 'Finish the introduction tutorial to learn basic controls', 100],
            ['First victory', 'Win your first match against AI opponents', 250],
            ['Level 10 reached', 'Reach character level 10', 500],
            ['Collect all items', 'Find and collect all hidden items in the first area', 300],
            ['Boss defeated', 'Defeat the first major boss enemy', 750],
            ['Complete chapter 1', 'Finish the first chapter of the main story', 1000],
            ['Multiplayer match', 'Play and complete your first online multiplayer match', 400],
            ['Achievement unlocked', 'Unlock your first game achievement', 200],
            ['Skill mastered', 'Master a specific skill or ability', 600],
            ['Side quest completed', 'Complete 5 side quests', 450],
            ['Collector', 'Collect 50 unique items', 800],
            ['Explorer', 'Discover all areas in the first region', 550],
            ['Perfectionist', 'Complete a level with 100% accuracy', 900],
            ['Speed runner', 'Complete the first chapter in under 30 minutes', 1200],
            ['Helper', 'Help another player complete a difficult task', 350],
        ];
        
        for ($i = 0; $i < $numberOfTasks; $i++) {
            $template = $taskTemplates[array_rand($taskTemplates)];
            
            $tasksToInsert[] = [
                'game_id' => $game->id,
                'name' => $template[0],
                'description' => $template[1],
                'reward' => $template[2],
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('tasks')->insert($tasksToInsert);
    }
}