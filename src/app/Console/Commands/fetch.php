<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Todo;
use App\Models\User;

#[Signature('fetch:placeholder')]
#[Description('Fetch placeholders from typicode jsonplaceholder')]
class fetch extends Command
{

    protected string $base_url = "https://jsonplaceholder.typicode.com";
    protected array $endpoints = [
        "posts" => [
            'model' => Post::class,
            'map' => [
                'id' => 'id',
                'title' => 'title',
                'body' => 'body',
                'user_id' => 'userId',
            ]
        ],
        "comments" => [
            'model' => Comment::class,
            'map' => [
                'post_id' => 'postId',
                'name' => 'name',
                'email' => 'email',
                'body' => 'body',
                'id' => 'id'
            ]
        ],
        "albums" => [
            'model' => Album::class,
            'map' => [
                'user_id' => 'userId',
                'id' => 'id',
                'title' => 'title'
            ]
        ],
        "photos" => [
            'model' => Photo::class,
            'map' => [
                'album_id' => 'albumId',
                'id' => 'id',
                'title' => 'title',
                'url' => 'url',
                'thumbnail_url' => 'thumbnailUrl'
            ]
        ],
        "todos" => [
            'model' => Todo::class,
            'map' => [
                'user_id' => 'userId',
                'id' => 'id',
                'title' => 'title',
                'completed' => 'completed'
            ]
        ],
        "users" => [
            'model' => User::class,
            'map' => [
                'id' => 'id',
                'name' => 'name',
                'username' => 'username',
                'email' => 'email',
                'street' => 'address.street',
                'suite' => 'address.suite',
                'city' => 'address.city',
                'zipcode' => 'address.zipcode',
                'geo_lat' => 'address.geo.lat',
                'geo_lng' => 'address.geo.lng',
                'phone' => 'phone',
                'website' => 'website',
                'company_name' => 'company.name',
                'company_catch_phrase' => 'company.catchPhrase',
                'company_bs' => 'company.bs',
            ] 
        ],
    ];

        
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Fetch data from JSONPlaceholder...");

        $all_data = []; 
        $data_schema = [];

        foreach($this->endpoints as $endpoint => $config) {
            $this->line("Fetching: {$endpoint}");

            $response = Http::timeout(30)->get("{$this->base_url}/{$endpoint}");

            if(!$response->successful()) {
                $this->error("Failed to fetch {$endpoint}. Status: " . $response->status());
                continue;
            }

            $data = $response->json();
            $mapped = $this->mapData($endpoint, $data, $config['map']);

            $all_data[$endpoint] = $mapped;
            $schema_str = json_encode(array_keys($data[0]));

            $count = is_array($data) ? count($data) : 0;

            $this->info("Saving {$count} records to {$config['model']}");

            $config['model']::insert($mapped);

            $this->info("Schema for {$endpoint} is {$schema_str}");
            $this->info("Saved {$count} records from {$endpoint}");
        }

        // $this->info(json_encode($all_data));
    }

    protected function mapData($endpoint, array $records, array $map): array
    {
        $mapped = [];


        foreach($records as $record) {
            $temp = [];

            foreach ($map as $dbField => $apiField) {
                $temp[$dbField] = data_get($record, $apiField);
            }

            $temp['created_at'] = date('Y-m-d H:i:s');
            $temp['updated_at'] = date('Y-m-d H:i:s');

            if($endpoint == 'users') {
                $temp['password'] = Hash::make('password');
            }

            array_push($mapped, $temp);
        }


        return $mapped;
    }
}
