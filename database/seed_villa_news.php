<?php

use App\Models\News;

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';
date_default_timezone_set('UTC');

$slug = 'villa-success-at-stamford-bridge';
$existing = News::where('slug', $slug)->first();
if ($existing !== null) {
    echo "The Stamford Bridge story already exists (news id {$existing['id']}).\n";
    exit(0);
}

News::create([
    'title' => 'Villa success at Stamford Bridge',
    'slug' => $slug,
    'excerpt' => 'Aston Villa made it 12 Premier League matches unbeaten with Monday’s 2-0 triumph at Chelsea.',
    'article' => implode("\n\n", [
        'Alysson’s first-half double secured the spoils in the capital, as the Villans played the majority of the second half with 10 men following João Gomes’ dismissal for a second bookable offence.',
        'Villa have lost just two of our last eight league matches against Chelsea, and have now won four of our previous five trips to Stamford Bridge.',
        'Unai Emery’s side last tasted defeat in the top flight in mid-September, over three months ago, and are now targeting a third successive victory on Boxing Day at home to Leeds United at Villa Park.',
        'You can view a gallery of images from our success over the Blues below…',
    ]),
    'author' => 'Aston Villa News',
    'featured_image' => '/VNH/public/uploads/pictures/1.jpg',
    'status' => 'published',
    'published_at' => date('Y-m-d H:i:s'),
]);

echo "Seeded the Stamford Bridge match report into the news table.\n";
