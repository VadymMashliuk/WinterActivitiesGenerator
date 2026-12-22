<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Idea;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('user_id'))
        {
            return redirect()->to('/');
        }
        return view('auth');
    }
    public function register()
    {
        $rules =
        [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[8]',
        ];
        if (!$this->validate($rules))
        {
            return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
        }
        $db = \Config\Database::connect();
        $userModel = new User();
        $ideaModel = new Idea();
        $db->transBegin();
        try
        {
            $userModel->insert([
                'username' => $this->request->getPost('username'),
                'passwordHash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'isActive' => 1
            ]);
            $userId = $db->insertID();
            //In the "where" column, a value "0" indicates that the winter activity should take place indoors, while "1" indicates that it should take place outdoors
            //In the "budget" column, the varying dollar amounts represent the cost of the winter activity
            $ideaModel->insertBatch([
                [
                    'description' => 'Make homemade pizza together (knead the dough, prepare a quick sauce, get the toppings and oven ready, assemble the pizza, and bake it)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a board game night (select games, prepare food and drinks, set the atmosphere, and handle the organization)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Watch a Christmas movie marathon (for example, "Home Alone", "The Grinch", "The Christmas Chronicles", "The Holiday", "Love Actually", "Holidate", "Klaus", "The Polar Express", "A Christmas Carol")',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, rain, frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Bake gingerbread cookies (prepare wheat flour, butter, sugar, honey, an egg, baking soda, and spices; mix the base; add the dry ingredients; chill; cut out shapes; and bake)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Have an at-home spa evening (set the mood, take a relaxing bath or warm shower, do some facial care, and unwind)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Make homemade mulled wine or cocoa (for example, velvety cocoa or spiced mulled wine)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Frost, snow',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Assemble a large jigsaw puzzle (prepare a space, sort the pieces, assemble the frame, put together the main section, and then fill in the remaining parts - the pieces that were initially difficult to identify)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a karaoke night (set up a screen, sound system and song queue; sing the first song together as a group; organize a "Boys vs. Girls" battle or a game of "karaoke roulette"; enhance the atmosphere with special lighting and a dress code)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Paint pictures or decorate ceramics (for ceramics, you could paint cups, plates, or flower pots; for pictures, you could paint on canvas or thick paper)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Prepare a themed dinner from another country (for example, prepare a Mexican, Italian, or Asian dinner)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Organize a winter-themed photoshoot (plan the timig; select looks and props; ensure the photos capture genuine emotions and playfulness in the snow)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, sun',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go ice skating (check the schedule for the specific day, prepare clothing and protective gear)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Frost, no rain',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Build a snowman (check the snow, roll 3 snowballs; add eyes, a nose, arms, and "clothing" to the snowman; for a creative twist, you could build an upside-down snowman, a dog and a cat, or even a mini-family)',
                    'where' => 1,
                    'budget' => '$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, light frost',
                    'forWhom' => 'For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Play a snowball fight (select appropriate snowballs, aim only below the shoulders; you could play "Capture the Flag", "Snow Target Range", or "Sniper on the Ice")',
                    'where' => 1,
                    'budget' => '$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, frost',
                    'forWhom' => 'For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go sledding (check the snow cover, choose the right equipment, and keep safety on the hill in mind)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'A lot of snow',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go on a winter picnic with a thermos (bring a foam sitting mat, thermal mugs or double-walled metal mugs; pack warm, enclosed sandwiches or cinnamon rolls, a mix of nuts, a mix of dried fruits, candied fruit, ginger cookies, wafers, marshmallows, and chicken broth or cream soup; the thermos should contain tea, hibiscus tea, or cocoa)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Sunny, light frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit a Christmas market (you can buy local crafts and mulled wine; you can see a large live Christmas tree, a nativity scene, a "Christmas barn", and a concert)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, dry cool weather',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Take a walk in a forest or park (for example, visit a real forest or well-maintained city parks)',
                    'where' => 1,
                    'budget' => '$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, sun',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Watch the sunrise at a beautiful location (check the cloud cover, dress warmly, and drive at the spot 20-25 minutes before sunrise)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Clear, no precipitation',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go skiing (if the temperature - in Celsius - hovers around 0 or slightly above, small local slopes may operate intermittently or only in snowmaking mode)',
                    'where' => 1,
                    'budget' => '$$$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go to the cinema (popcorn and drinks at the cinema concession stand cost more than at regular shops, which might be nearby)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go bowling (book a spot in advance; wear clean socks; and if children are playing, ask beforehand to have the automatic lane bumpers activated so the ball doesnt roll into the gutter)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go to an aquapark (some aquaparks have a sauna area where visitors must be undressed and wrapped in a sheet provided to them)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit the sauna or thermal pools (wearing synthetic swimwear in the sauna is inappropriate for hygiene reasons - a sauna sheet must be used)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Frost, snow',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit a museum or an exhibition (if the museum has a scheduled lunch break, you should arrive in the morning or in the afternoon)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit an escape room (book a game for a specific day and time via website or by phone)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Play billiards (available tables fill up quickly on Saturday evenings, so call the venue before you head out to reserve a table for a specific time; do not place drink glasses on the rails of the billiard table while playing, as clubs may impose heavy fines for spilling liquid onto the cloth)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit a buldering gym (bring comfortable sportwear, a change of footwear fo walking to the locker room, and a bottle of water; in bouldering, you climb without a rope at a height of 4-4,5 meters above thick, soft mats; do not stand or sit on the mats directly beneath another climber, to avoid collision when he/she jump down)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Attend a pottery workshop (after hand-building or working on a potters wheel, the clay must dry, undergo an initial firing in a kiln, be glazed, and then go through a second firing; before working on the potters wheel, it is advisable to trim long nails, remove rings, remove bracelets, and wear comfortable clothing; for one-off group or individual sessions, you must book in advance via the website or by calling the instructor)',
                    'where' => 1,
                    'budget' => '$$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go to a café for dessert and coffee (hot beverage options include espresso, americano, cappuccino, latte, or filter coffee; dessert options include simple baked goods, a slice of cake, or a piece of pastry)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Arrange a romantic dinner date (book a table in the corner of the restaurant; order dished from the menu and wine; organize a short walk, a visit to an exhibition, a movie, or a workshop either before or after dinner)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Attend a winter festival or concert (if its an outdoor concert, be sure to wear thermal underwear, warm footwear, and gloves; tickets for concerts should be booked in advance)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'It depends on the event',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Take a day trip to a neighboring city (if you dont want to look for parking in the center of a large city, you can take the train; focus your plans on walking around the city, visiting towers, and stopping by cafés)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Sunny, with no strong wind',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go on a winter hike in the mountains (for your first winter hike, choose a one-day route, consider the limited daylight hours, and join an organized group; pack thermal underwear, fleece clothing, windproof and snowproof trousers, and a warm down or synthetic-insulated jacket, along with spare socks and gloves; prepare the essential gear for a safe hike)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, clear weather',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go snowboarding (bring elbow pads / wrist guards and a helmet; apply fresh wax and check that the edges are sharp - otherwise, the board will slip during turns on the icy evening slopes; check the resorts website to ensure the lifts are fully operational)',
                    'where' => 1,
                    'budget' => '$$$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, frost',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit the zoo in winter (most zoos close by evening in the winter, and ticket counters as well as entrances to indoor pavilions stop admitting visitors 30-60 minutes before closing time, so the best time to visit is between 10:00 and 12:00; please note that some zoos may prohibit entry with dogs; outdoor areas in forest-style zoos can be chilly, while the temperature inside tropical pavilions may be quite warm, so it is advisable to wear a jacket that is easy to unfasten or remove once indoors)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Dry weather, light frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Organize a scavenger hunt for the citys winter decorations (set up a photo bingo game - the first person to find and photograph 5 specific required items while out for walk wins)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, no precipitation',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Make a bird feeder (create an eco-friendly feeder from half an orange, make a classic feeder from a plastic bottle, or coat pinecones with peanut butter)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go ice skating outdoors (check the weather and webcams beforehand, dress appropriately, and bring a thermos along)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Frostly, dry',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go for a walk with hot tea in a thermos (try sea buckthorn tea with orange and honey, a spiced *karkade* "Winter Mulled Wine", or classic black tea with thyme and lemon)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Frost, snow',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Create an album of shared photos (choose an album format; select and organize the photos; add atmospheric details that will make the album special)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a tasting of various cheeses and sweets (select the cheeses; prepare the perfect sweet pairings; take the cheeses out of the refrigerator 30-40 minutes before the tasting so their full flavor profile can emerge)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Assemble a LEGO set or another construction kit (choose one that suits your mood; set up the workspace efficiently and create the right atmosphere for the evening)',
                    'where' => 0,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a video game night (select games suited to the group; handle technical setup 10 minutes before starting; prepare the right atmosphere and snacks that wont leave buttons sticky)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Make your own candles (create a scented soy wax candle, or make quick candles using items you already have at home)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Host a themed evening with a dress code (for example, an "Aprés-ski", "The Great Gatsby" / "1920s Mafia", "Pajama Movie Marathon / Hygge", or "Movie Characters or Favorite Memes" theme)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Take photos together using a DIY "photo booth" (hang a shiny tinsel curtain or a solid-colored throw blanket on the wall as a backdrop; set up your phone on a tripod or a stack of books, and use an app like "Simple Booth" or "Fun Event" to automatically capture a series of 4 shots with a timer; you can then print out the photo strip the next day at a nearby kiosk)',
                    'where' => 0,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Visit an indoor amusement park (some trampoline parks may require non-slip socks for both children and accompanying adults; admission may be restricted to ages 7 and up, and visitors under 14 may need to be accompanied by an adult)',
                    'where' => 1,
                    'budget' => '$$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Organize a phone-free day featuring various activities (hide your phone in the morning and make breakfast; take a walk in nature while making notes on paper; engage in a hands-on hobby of your choice; in the evening, prepare dinner and play board games)',
                    'where' => 1,
                    'budget' => '$$',
                    'whatKindOfWeatherIsSuitable' => 'Any',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
                [
                    'description' => 'Go to a country cottage with a fireplace (check if firewood is available on-site; plan the winter drive; bring along warm wool socks, board games, marshmallows or chestnuts to roast by the fire, and your favourite food)',
                    'where' => 1,
                    'budget' => '$$$$$',
                    'whatKindOfWeatherIsSuitable' => 'Snow, frost',
                    'forWhom' => 'For a couple,For friends,For the family',
                    'users_id' => $userId,
                ],
            ]);
            if ($db->transStatus() === false)
            {
                throw new \RuntimeException('Error writing to the database');
            }
            $db->transCommit();
            return redirect()->to('/auth')->with('success', 'Registration successful!');
        }
        catch (\Throwable $e)
        {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to create an account');
        }
    }
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $userModel = new User();
        $user = $userModel->where('username', $username)
        ->first();
        if (!$user || !password_verify($password, $user['passwordHash']))
        {
            return redirect()->back()
            ->with('error', 'Incorrect login or password');
        }
        if ((int) $user['isActive'] !== 1)
        {
            return redirect()->back()
            ->with('error', 'Your account is inactive');
        }
        $session = session();
        $session->regenerate();
        $session->set([
            'user_id' => $user['id'],
            'username' => $user['username']
        ]);
        return redirect()->to('/');
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}