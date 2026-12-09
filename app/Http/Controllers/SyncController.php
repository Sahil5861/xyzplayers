<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\ContentNetwork;
use App\Models\Genre;


use App\Models\Movie;
use App\Models\MovieContentNetwork;


use App\Models\Channel;

use App\Models\WebSeries;
use App\Models\WebSeriesSeason;
use App\Models\WebSeriesEpisode;
use App\Models\WebSeriesContentNetwork;

use App\Models\TvChannel;
use App\Models\TvShow;
use App\Models\TvShowSeason;
use App\Models\TvShowEpisode;
use App\Models\TvShowContentNetwork;

use App\Models\TvChannelPak;
use App\Models\TvShowPak;
use App\Models\TvShowSeasonPak;
use App\Models\TvShowEpisodePak;
use App\Models\TvShowPakContentNetwork;


use App\Models\KidsChannel;
use App\Models\KidsChannelContentNetwork;
use App\Models\KidsShow;
use App\Models\KidShowsSeason;
use App\Models\KidshowsEpisode;


use App\Models\RelChannel;
use App\Models\RelChannelContentNetwork;
use App\Models\RelShow;
use App\Models\RelShowsEpisode;


use App\Models\SportsCategory;
use App\Models\SportCategoryContentNetwork;
use App\Models\SportsTournament;
use App\Models\TournamentSeason;
use App\Models\TournamentMatches;


use App\Models\Laughterhow;
use App\Models\LaugtershowContentNetwork;


use App\Models\StageshowPak;
use App\Models\StageshowPakContentNetwork;



use Illuminate\Support\Facades\DB;


class SyncController extends Controller
{
    private function checkAuth($token){
        if ($token != env('SYNC_SECRET')) {
            abort(401, 'Unauthorized');
        }
    }
    public function syncMovies(Request $request)
    {
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Actual movie data is nested under data.data
        $movieData = $request->input('data.data') ?? $request->input('data') ?? [];

        if (empty($movieData)) {
            return response()->json([
                'status' => false,
                'message' => 'No data received'
            ], 422);
        }

        $is_update = !empty($movieData['id']);

        $movie = $is_update ? Movie::find($movieData['id']) : new Movie();

        if ($is_update && !$movie) {
            return response()->json([
                'status' => false,
                'message' => 'Movie not found for update'
            ], 404);
        }

        $movie->name           = $movieData['name'] ?? null;
        $movie->banner         = $movieData['banner'] ?? null;
        $movie->description    = $movieData['movie_description'] ?? null;
        $movie->release_date   = $movieData['release_date'] ?? null;
        $movie->status         = $movieData['status'] ?? null;
        $movie->index          = $movieData['index'] ?? 0;
        $movie->movie_order    = $movieData['index'] ?? 0;
        $movie->is_recent      = (($movieData['is_recent'] ?? null) == 'on') ? 1 : 0;
        $movie->is_sd          = (($movieData['is_sd'] ?? null) == 'on') ? 1 : 0;
        $movie->recent_date    = $movieData['recent_date'] ?? now();
        $movie->source_type    = $movieData['source_type'] ?? null;
        $movie->youtube_trailer = $movieData['trailer_url'] ?? null;
        $movie->movie_url      = $movieData['movie_url'] ?? null;
        $movie->backup_url     = $movieData['bk_url'] ?? null;

        $movie->genres = !empty($movieData['movie_genre']) && is_array($movieData['movie_genre'])
            ? implode(',', $movieData['movie_genre'])
            : '';

        if (!empty($movieData['hidden_countries']) && is_array($movieData['hidden_countries'])) {
            $movie->countries = implode(',', $movieData['hidden_countries']);
        } else {
            $movie->countries = '';
        }

        if (($movieData['is_recent'] ?? null) == 'on' && !$is_update) {
            $recent_movies = Movie::whereNull('deleted_at')->where('is_recent', 1)->get();

            foreach ($recent_movies as $r_movie) {
                $r_movie->recent_index = $r_movie->recent_index + 1;
                $r_movie->save();
            }
            $movie->recent_index = 1;
        }

        if ($movie->save()) {
            MovieContentNetwork::where('movie_id', $movie->id)->delete();
            DB::table('content_network_log')
                ->where('content_id', $movie->id)
                ->where('content_type', 1)
                ->delete();

            if (!empty($movieData['content_network']) && is_array($movieData['content_network'])) {
                foreach ($movieData['content_network'] as $network) {
                    $MovieNetwork = new MovieContentNetwork();
                    $MovieNetwork->movie_id   = $movie->id;
                    $MovieNetwork->network_id = $network;

                    if ($MovieNetwork->save()) {
                        DB::table('content_network_log')->insert([
                            'content_id'   => $movie->id,
                            'network_id'   => $network,
                            'content_type' => 1,
                        ]);
                    }
                }
            }

            return response()->json([
                'status'  => true,
                'message' => 'Movie Synced'
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Sync Failed'
        ], 500);
    }

    public function syncMovieDelete(Request $reqeust){
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $id = $request->data['id'];
        $movie = Movie::where('id',base64_decode($id))->first();

        
        $movie->deleted_at = time();
        if($movie->save()){

            MovieContentNetwork::where('movie_id',$movie->id)->delete();
            $links = MovieLink::where('movie_id', $movie->id)->get();
            if ($links) {
                MovieLink::where('movie_id', $movie->id)->delete();
            }

            $sync = new SyncService();

            return response()->json([
                'status' => true,
                'message' => 'Movie Synced'
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Sync Failed'
            ]);
        }
    }

    public function syncMovieStatus(Request $request){
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $id = $request->data['id'];


        $movie = Movie::find(base64_decode($id));        
        if($movie){
            $movie->status = $movie->status == 1 ? 0 : 1;
            $movie->save();

            return response()->json([
                'status' => true,
                'message' => 'Movie Synced'
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Sync Failed'
            ]);
        }
    }

    public function syncMovieRecentStatus(Request $request){
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $id = $request->data['id'];


        $movie = Movie::find(base64_decode($id));        
        if($movie){
            $movie->is_recent = $movie->is_recent == 1 ? 0 : 1;
            $movie->save();

            return response()->json([
                'status' => true,
                'message' => 'Movie Synced'
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Sync Failed'
            ]);
        }
    }

    public function syncMovieUpdateOrder(Request $request){
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $ids = $request->data['ids'];
        if (!empty($ids)) {
            foreach ($ids as $index => $id) {
                Movie::where('id', $id)->update(['movie_order' => $index + 1]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Movie Order Synced'
        ]);
    }

    public function syncMovieImport(Request $request)
    {
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = $request->input('data');

        $playlistId = $data['playlist_id'];
        $genres = implode(',', $data['genres'] ?? []);

        $apiKey = 'AIzaSyBrsmSKZ5yG6BFkVHsHMxLCkSsvzaH7szk';

        $baseurl = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&maxResults=50&playlistId={$playlistId}&key={$apiKey}";

        $nextPageToken = null;

        do {

            $url = $baseurl;

            if ($nextPageToken) {
                $url .= "&pageToken=".$nextPageToken;
            }

            $response = file_get_contents($url);

            $youtubeData = json_decode($response, true);

            if (!isset($youtubeData['items'])) {
                break;
            }

            foreach ($youtubeData['items'] as $item) {

                $snippet = $item['snippet'];

                $movieName = $snippet['title'] ?? null;
                $movieUrl = $snippet['resourceId']['videoId'] ?? null;

                if (
                    trim($movieName) == 'Private video' ||
                    Movie::where('name', $movieName)
                        ->where('movie_url', $movieUrl)
                        ->exists()
                ) {
                    continue;
                }

                $banner = $snippet['thumbnails']['high']['url'] ?? null;

                if ($banner) {
                    $banner = explode('?', $banner)[0];
                }

                $movie = new Movie();

                $count = Movie::count() + 1;

                $movie->name = $movieName;
                $movie->description = $snippet['description'] ?? null;
                $movie->banner = $banner;
                $movie->status = 0;
                $movie->source_type = 'YoutubeLive';
                $movie->movie_url = $movieUrl;
                $movie->genres = $genres;
                $movie->index = $count;
                $movie->movie_order = $count;
                $movie->playlist_id = $playlistId;
                $movie->recent_index = (Movie::max('recent_index') ?? 0) + 1;

                $movie->save();

                foreach (($data['content_network'] ?? []) as $network) {

                    MovieContentNetwork::create([
                        'movie_id' => $movie->id,
                        'network_id' => $network
                    ]);

                    DB::table('content_network_log')->insert([
                        'content_id' => $movie->id,
                        'network_id' => $network,
                        'content_type' => $movie->content_type,
                    ]);
                }
            }

            $nextPageToken = $youtubeData['nextPageToken'] ?? null;

        } while ($nextPageToken);

        return response()->json([
            'status' => true,
            'message' => 'Playlist Synced Successfully'
        ]);
    }

    public function syncMovieImportCsv(Request $request)
    {
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $movies = $request->input('data.movies', []);

        foreach ($movies as $item) {

            $movieData = $item['movie'];
            $networkIds = $item['content_networks'] ?? [];

            $movie = Movie::updateOrCreate(
                [
                    'name' => $movieData['name']
                ],
                [
                    'index' => $movieData['index'],
                    'movie_order' => $movieData['movie_order'],
                    'source_type' => $movieData['source_type'],
                    'movie_url' => $movieData['movie_url'],
                    'poster' => $movieData['poster'],
                    'banner' => $movieData['banner'],
                    'genres' => $movieData['genres'],
                    'status' => $movieData['status'],
                    'description' => $movieData['description'],
                ]
            );

            MovieContentNetwork::where('movie_id', $movie->id)->delete();

            DB::table('content_network_log')
                ->where('content_id', $movie->id)
                ->where('content_type', $movie->content_type)
                ->delete();

            foreach ($networkIds as $networkId) {

                MovieContentNetwork::create([
                    'movie_id' => $movie->id,
                    'network_id' => $networkId
                ]);

                DB::table('content_network_log')->insert([
                    'content_id' => $movie->id,
                    'network_id' => $networkId,
                    'content_type' => $movie->content_type,
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'CSV Movies Synced Successfully'
        ]);
    }

    public function syncMovieDeleteMulti(Request $request)
    {
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $ids = $request->input('data.ids', []);
        $table = $request->input('data.table');

        DB::table($table)
            ->whereIn('id', $ids)
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Movies Deleted Successfully'
        ]);
    }

    public function syncMovieUpdateMulti(Request $request)
    {
        if ($request->secret != env('SYNC_SECRET')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $ids = $request->input('data.ids', []);
        $table = $request->input('data.table');
        $status = $request->input('data.status');

        if ($table !== 'movies') {
            return response()->json([
                'status' => false,
                'message' => 'Invalid Table'
            ], 400);
        }

        DB::table($table)
            ->whereIn('id', $ids)
            ->update([
                'status' => $status
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Movies Updated Successfully'
        ]);
    }

    public function syncMovieRecentOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            Movie::where('id', $id)
                ->update([
                    'recent_index' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Recent Movie Order Synced'
        ]);
    }

    public function syncMovieRecentSDOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            Movie::where('id', $id)
                ->update([
                    'recent_index' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Recent SD Movie Order Synced'
        ]);
    }



    // channels
    public function syncChannel(Request $request)
    {
        $channelData = $request->input('data.channel');

        Channel::updateOrCreate(
            [
                'id' => $channelData['id']
            ],
            $channelData
        );

        return response()->json([
            'status' => true,
            'message' => 'Channel Synced'
        ]);
    }

    public function syncChannelDelete(Request $request)
    {
        $id = $request->input('data.id');

        $channel = Channel::find(base64_decode($id));

        if ($channel) {
            $channel->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Channel Deleted'
        ]);
    }

    public function syncChannelStatus(Request $request)
    {
        $id = $request->input('data.id');

        $channel = Channel::find(base64_decode($id));

        if ($channel) {

            $channel->status =
                $channel->status == 1 ? 0 : 1;

            $channel->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Channel Status Synced'
        ]);
    }

    public function syncChannelImportCsv(Request $request)
    {
        $channels = $request->input('data.channels', []);

        foreach ($channels as $channelData) {

            Channel::updateOrCreate(
                [
                    'channel_number' => $channelData['channel_number']
                ],
                $channelData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncChannelSwapNumber(Request $request)
    {
        $old = $request->input('data.old_channel_number');
        $new = $request->input('data.new_channel_number');

        $channel1 = Channel::where('channel_number', $old)->first();
        $channel2 = Channel::where('channel_number', $new)->first();

        if ($channel1 && $channel2) {

            $temp = $channel1->channel_number;

            $channel1->channel_number = $channel2->channel_number;
            $channel2->channel_number = $temp;

            $channel1->save();
            $channel2->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncChannelSaveOrder(Request $request)
    {
        $channels = $request->input('data.channels', []);
        $minRange = (int) $request->input('data.min_range', 1);

        $lockedIds = [];

        foreach ($channels as $ch) {
            if ((int)$ch['position_locked'] === 1) {
                $lockedIds[] = (int)$ch['id'];
            }
        }

        $lockedNumbers = Channel::whereIn('id', $lockedIds)
            ->pluck('channel_number')
            ->toArray();

        $availableNums = [];
        $counter = $minRange;

        while (count($availableNums) < (count($channels) - count($lockedIds))) {

            if (!in_array($counter, $lockedNumbers)) {
                $availableNums[] = $counter;
            }

            $counter++;
        }

        
        DB::transaction( function () use ($channels, $availableNums) {
            $pointer = 0;
            foreach ($channels as $ch) {

                if ((int)$ch['position_locked'] === 1) {

                    Channel::where('id', $ch['id'])
                        ->update([
                            'position_locked' => 1
                        ]);

                } else {

                    $this->moveConflictingChannel($ch['id'], $availableNums[$pointer]);


                    Channel::where('id', $ch['id'])
                        ->update([
                            'channel_number' => $availableNums[$pointer],
                            'position_locked' => 0
                        ]);

                    $pointer++;
                }
            }
        });

        return response()->json([
            'status' => true
        ]);
    }

    private function moveConflictingChannel($channelId, $newNumber)
    {
        $existingChannel = Channel::where('channel_number', $newNumber)
            ->where('id', '!=', $channelId)
            ->first();

        if ($existingChannel) {

            // $lastNumber = Channel::max('channel_number') + 1;
            static $lastNumber = null;

            if ($lastNumber === null) {
                $lastNumber = Channel::max('channel_number');
            }

            $lastNumber++;

            $existingChannel->update([
                'channel_number' => $lastNumber
            ]);
        }
    }


    // websereis
    public function syncWebSeries(Request $request)
    {
        $webseriesData = $request->input('data.webseries');
        $networks = $request->input('data.content_network', []);

        $webseries = WebSeries::updateOrCreate(
            [
                'id' => $webseriesData['id']
            ],
            $webseriesData
        );

        WebSeriesContentNetwork::where(
            'webseries_id',
            $webseries->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $webseries->id)
            ->where('content_type', $webseries->content_type)
            ->delete();

        foreach ($networks as $network) {

            WebSeriesContentNetwork::create([
                'webseries_id' => $webseries->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $webseries->id,
                'network_id' => $network,
                'content_type' => $webseries->content_type,
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesDelete(Request $request)
    {
        $id = $request->input('data.id');

        $webseries = WebSeries::find(
            base64_decode($id)
        );

        if ($webseries) {

            WebSeriesContentNetwork::where(
                'webseries_id',
                $webseries->id
            )->delete();

            // Delete Content Network Logs
            DB::table('content_network_log')
                ->where('content_id', $webseries->id)
                ->where('content_type', $webseries->content_type)
                ->delete();

            $webseries->deleted_at = time();
            $webseries->save();

            WebSeriesSeason::where(
                'web_series_id',
                $webseries->id
            )->delete();

            WebSeriesEpisode::whereIn(
                'season_id',
                WebSeriesSeason::where(
                    'web_series_id',
                    $webseries->id
                )->pluck('id')
            )->delete();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesStatus(Request $request)
    {
        $id = $request->input('data.id');

        $webseries = WebSeries::find(
            base64_decode($id)
        );

        if ($webseries) {

            $webseries->status =
                $webseries->status == 1 ? 0 : 1;

            $webseries->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            WebSeries::where('id', $id)
                ->update([
                    'series_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesSliderStatus(Request $request)
    {
        $id = $request->input('data.id');

        $slider = WebseriesSlider::find(
            base64_decode($id)
        );

        if ($slider) {

            $slider->status =
                $slider->status == 1 ? 0 : 1;

            $slider->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesSlider(Request $request)
    {
        $sliderData = $request->input('data.slider');

        WebseriesSlider::updateOrCreate(
            [
                'id' => $sliderData['id']
            ],
            $sliderData
        );

        return response()->json([
            'status' => true,
            'message' => 'Slider Synced Successfully'
        ]);
    }

    public function syncWebSeriesSliderDelete(Request $request)
    {
        $id = $request->input('data.id');

        $slider = WebseriesSlider::find(
            base64_decode($id)
        );

        if ($slider) {

            $slider->deleted_at = time();
            $slider->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Slider Deleted Successfully'
        ]);
    }

    // webseries seasons
    public function syncWebSeriesSeason(Request $request)
    {
        $seasonData = $request->input('data.season');

        WebSeriesSeason::updateOrCreate(
            [
                'id' => $seasonData['id']
            ],
            collect($seasonData)->except('id')->toArray()
        );

        return response()->json([
            'status' => true,
            'message' => 'Season Synced'
        ]);
    }

    public function syncWebSeriesSeasonDelete(Request $request)
    {
        $id = $request->input('data.id');

        $season = WebSeriesSeason::find(
            base64_decode($id)
        );

        if ($season) {

            $season->deleted_at = time();
            $season->save();

            WebSeriesEpisode::where(
                'season_id',
                $season->id
            )->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Season Deleted'
        ]);
    }

    public function syncWebSeriesSeasonOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            WebSeriesSeason::where('id', $id)
                ->update([
                    'season_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Season Order Synced'
        ]);
    }

    public function syncWebSeriesSeasonStatus(Request $request)
    {
        $id = $request->input('data.id');

        $season = WebSeriesSeason::find(
            base64_decode($id)
        );

        if ($season) {

            $season->status =
                $season->status == 1 ? 0 : 1;

            $season->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Season Status Synced'
        ]);
    }


    // webseries episodes
    public function syncWebSeriesEpisode(Request $request)
    {
        $episodeData = $request->input('data.episode');

        WebSeriesEpisode::updateOrCreate(
            [
                'id' => $episodeData['id']
            ],
            collect($episodeData)->except('id')->toArray()
        );

        return response()->json([
            'status' => true,
            'message' => 'Episode Synced'
        ]);
    }

    public function syncWebSeriesEpisodeDelete(Request $request)
    {
        $id = $request->input('data.id');

        $episode = WebSeriesEpisode::find(
            base64_decode($id)
        );

        if ($episode) {
            $episode->deleted_at = time();
            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesEpisodeOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            WebSeriesEpisode::where('id', $id)
                ->update([
                    'episoade_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncWebSeriesEpisodeStatus(Request $request)
    {
        $id = $request->input('data.id');

        $episode = WebSeriesEpisode::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->status =
                $episode->status == 1 ? 0 : 1;

            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function checkIsExist($name, $url, $table, $column1, $column2)
    {
        return DB::table($table)
            ->where(function ($query) use ($name, $url, $column1, $column2) {

                $query->whereRaw(
                    "LOWER(TRIM($column1)) = ?",
                    [strtolower(trim($name))]
                );

                if (!empty($url)) {
                    $query->orWhereRaw(
                        "LOWER(TRIM($column2)) = ?",
                        [strtolower(trim($url))]
                    );
                }
            })
            ->first();
    }
    public function syncEpisodePlaylistImport(Request $request){
        $data = $request->input('data');


        $playlistId = $data['playlist_id'];
        $season_id  = $data['season_id'];
        $type       = $data['type'];

        $apiKey = 'AIzaSyBrsmSKZ5yG6BFkVHsHMxLCkSsvzaH7szk';
        $baseurl = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&maxResults=50&playlistId={$playlistId}&key={$apiKey}";
        $nextPageToken = null;

        do {
            $url = $baseurl;
            if ($nextPageToken) {
                $url .= "&pageToken=" . $nextPageToken;
            }

            $ch = curl_init($url);
    
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
            $response = curl_exec($ch);
    
            if(curl_errno($ch)) {
                $error_msg = curl_error($ch);
                curl_close($ch);
                return response()->json(['success' => false, 'error' => $error_msg], 500);
            }
            curl_close($ch);
            
            $data = json_decode($response, true);        

            if (!isset($data['items'])) break;

            foreach ($data['items'] as $key => $item) {    
                $snippet = $item['snippet'];
                $seriesName = $snippet['title'] ?? null;
                $series_url = $snippet['resourceId']['videoId'] ?? null;

                if ($this->checkIsExist($seriesName, $series_url, 'web_series_episoade', 'Episoade_Name', 'url') || trim($seriesName) == 'Private video') {
                    continue;
                }

                $rawBannerUrl = $snippet['thumbnails']['high']['url'] ?? null;
                $cleanBannerUrl = $rawBannerUrl ? explode('?', $rawBannerUrl)[0] : null;
                        
                $episode = new WebSeriesEpisode();

                $channel_number = WebSeriesEpisode::whereNull('deleted_at')->count();
                $formated_number = $channel_number + 1;   

                $episode->Episoade_Name = $seriesName;            
                $episode->episoade_image = $cleanBannerUrl ?? null;            
                $episode->episoade_description = $snippet['description'] ?? null;
                $episode->episoade_order = $formated_number;            
                $episode->season_id = $seadon_id;            
                $episode->downloadable = 0;            
                $episode->type = $type;            
                $episode->status = 0;            
                $episode->source = 'Youtube';            
                $episode->url = $series_url;            
                $episode->skip_available =  0;            
                $episode->intro_start = null;            
                $episode->intro_end = null;
                $episode->playlist_id = $playlistId;

                $episode->save();                
            }

            $nextPageToken = $data['nextPageToken'] ?? null;                    
        } while ($nextPageToken); 
    }

    public function syncEpisodeCsvImport(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            WebSeriesEpisode::updateOrCreate(
                [
                    'Episoade_Name' => $episodeData['Episoade_Name'],
                    'season_id'     => $episodeData['season_id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Episodes Synced'
        ]);
    }


    // tv channels
    public function syncTvChannel(Request $request)
    {
        $channelData = $request->input('data.tvchannel');
        $networks = $request->input('data.content_networks', []);

        $tvchannel = TvChannel::updateOrCreate(
            [
                'id' => $channelData['id']
            ],
            $channelData
        );

        TvShowContentNetwork::where(
            'show_id',
            $tvchannel->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $tvchannel->id)
            ->where('content_type', '4')
            ->delete();

        foreach ($networks as $network) {

            TvShowContentNetwork::create([
                'show_id' => $tvchannel->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $tvchannel->id,
                'network_id' => $network,
                'content_type' => '4',
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelStatus(Request $request)
    {
        $id = $request->input('data.id');

        $tvchannel = TvChannel::find(
            base64_decode($id)
        );

        if ($tvchannel) {

            $tvchannel->status =
                $tvchannel->status == 1 ? 0 : 1;

            $tvchannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelDelete(Request $request)
    {
        $id = $request->input('data.id');

        $tvchannel = TvChannel::find(
            base64_decode($id)
        );

        if ($tvchannel) {

            $tvchannel->deleted_at = time();
            $tvchannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvChannel::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    // tv shows

    public function syncTvShow(Request $request)
    {
        $tvshowData = $request->input('data.tvshow');

        TvShow::updateOrCreate(
            [
                'id' => $tvshowData['id']
            ],
            $tvshowData
        );

        return response()->json([
            'status' => true,
            'message' => 'TV Show Synced'
        ]);
    }


    public function syncTvShowDelete(Request $request)
    {
        $id = $request->input('data.id');

        $tvshow = TvShow::find(
            base64_decode($id)
        );

        if ($tvshow) {

            $tvshow->deleted_at = time();
            $tvshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowStatus(Request $request)
    {
        $id = $request->input('data.id');

        $tvshow = TvShow::find(
            base64_decode($id)
        );

        if ($tvshow) {

            $tvshow->status =
                $tvshow->status == 1 ? 0 : 1;

            $tvshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShow::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'TV Show Order Synced'
        ]);
    }


    // tv shows seasons
    public function syncTvShowSeason(Request $request)
    {
        $seasonData = $request->input('data.season');

        TvShowSeason::updateOrCreate(
            [
                'id' => $seasonData['id']
            ],
            $seasonData
        );

        return response()->json([
            'status' => true,
            'message' => 'TV Show Season Synced'
        ]);
    }

    public function syncTvShowSeasonStatus(Request $request)
    {
        $id = $request->input('data.id');

        $season = TvShowSeason::find(
            base64_decode($id)
        );

        if ($season) {

            $season->status =
                $season->status == 1 ? 0 : 1;

            $season->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowSeasonDelete(Request $request)
    {
        $id = $request->input('data.id');

        $seasonId = base64_decode($id);

        $season = TvShowSeason::find($seasonId);

        if ($season) {

            // Delete season
            $season->deleted_at = time();
            $season->save();

            // Delete all episodes of this season
            TvShowEpisode::where('season_id', $seasonId)
                ->update([
                    'deleted_at' => time()
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowSeasonOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShowSeason::where('id', $id)
                ->update([
                    'season_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'TV Show Season Order Synced'
        ]);
    }

    // tv show episodes
    public function syncTvShowEpisode(Request $request)
    {
        $episodeData = $request->input('data.episode');

        TvShowEpisode::updateOrCreate(
            [
                'id' => $episodeData['id']
            ],
            $episodeData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeStatus(Request $request)
    {
        $id = $request->input('data.id');

        $episode = TvShowEpisode::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->status =
                $episode->status == 1 ? 0 : 1;

            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeDelete(Request $request)
    {
        $id = $request->input('data.id');

        $episode = TvShowEpisode::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->deleted_at = time();
            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShowEpisode::where('id', $id)
                ->update([
                    'episoade_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncTvShowEpisodePlaylistImport(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            TvShowEpisode::updateOrCreate(
                [
                    'id' => $episodeData['id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeCsvImport(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            TvShowEpisode::updateOrCreate(
                [
                    'title' => $episodeData['title'],
                    'season_id' => $episodeData['season_id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }




    // tv channels pak
    public function syncTvChannelPak(Request $request)
    {
        $channelData = $request->input('data.tvchannel');
        $networks = $request->input('data.content_networks', []);

        $tvchannel = TvChannelPak::updateOrCreate(
            [
                'id' => $channelData['id']
            ],
            $channelData
        );

        TvShowPakContentNetwork::where(
            'show_id',
            $tvchannel->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $tvchannel->id)
            ->where('content_type', '4')
            ->delete();

        foreach ($networks as $network) {

            TvShowPakContentNetwork::create([
                'show_id' => $tvchannel->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $tvchannel->id,
                'network_id' => $network,
                'content_type' => '5',
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelStatusPak(Request $request)
    {
        $id = $request->input('data.id');

        $tvchannel = TvChannelPak::find(
            base64_decode($id)
        );

        if ($tvchannel) {

            $tvchannel->status =
                $tvchannel->status == 1 ? 0 : 1;

            $tvchannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelDeletePak(Request $request)
    {
        $id = $request->input('data.id');

        $tvchannel = TvChannelPak::find(
            base64_decode($id)
        );

        if ($tvchannel) {

            $tvchannel->deleted_at = time();
            $tvchannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvChannelOrderPak(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvChannelPak::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // tv shows pak

    public function syncTvShowPak(Request $request)
    {
        $tvshowData = $request->input('data.tvshow');

        TvShowPak::updateOrCreate(
            [
                'id' => $tvshowData['id']
            ],
            $tvshowData
        );

        return response()->json([
            'status' => true,
            'message' => 'TV Show Synced'
        ]);
    }


    public function syncTvShowDeletePak(Request $request)
    {
        $id = $request->input('data.id');

        $tvshow = TvShowPak::find(
            base64_decode($id)
        );

        if ($tvshow) {

            $tvshow->deleted_at = time();
            $tvshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowStatusPak(Request $request)
    {
        $id = $request->input('data.id');

        $tvshow = TvShowPak::find(
            base64_decode($id)
        );

        if ($tvshow) {

            $tvshow->status =
                $tvshow->status == 1 ? 0 : 1;

            $tvshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowOrderPak(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShowPak::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'TV Show Order Synced'
        ]);
    }


    // tv show pak seasons
    public function syncTvShowPakSeason(Request $request)
    {
        $seasonData = $request->input('data.season');

        TvShowSeasonPak::updateOrCreate(
            [
                'id' => $seasonData['id']
            ],
            $seasonData
        );

        return response()->json([
            'status' => true,
            'message' => 'TV Show Pak Season Synced'
        ]);
    }


    public function syncTvShowPakSeasonStatus(Request $request)
    {
        $id = $request->input('data.id');

        $season = TvShowSeasonPak::find(
            base64_decode($id)
        );

        if ($season) {

            $season->status =
                $season->status == 1 ? 0 : 1;

            $season->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowPakSeasonDelete(Request $request)
    {
        $id = $request->input('data.id');

        $season = TvShowSeasonPak::find(
            base64_decode($id)
        );

        if ($season) {

            $season->deleted_at = time();
            $season->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowPakSeasonOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShowSeasonPak::where('id', $id)
                ->update([
                    'season_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'TV Show Pak Season Order Synced'
        ]);
    }


    // tv show episodes Pak
    public function syncTvShowEpisodePak(Request $request)
    {
        $episodeData = $request->input('data.episode');

        TvShowEpisodePak::updateOrCreate(
            [
                'id' => $episodeData['id']
            ],
            $episodeData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeStatusPak(Request $request)
    {
        $id = $request->input('data.id');

        $episode = TvShowEpisodePak::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->status =
                $episode->status == 1 ? 0 : 1;

            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeDeletePak(Request $request)
    {
        $id = $request->input('data.id');

        $episode = TvShowEpisodePak::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->deleted_at = time();
            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeOrderPak(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TvShowEpisodePak::where('id', $id)
                ->update([
                    'episoade_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodePlaylistImportPak(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            TvShowEpisodePak::updateOrCreate(
                [
                    'id' => $episodeData['id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncTvShowEpisodeCsvImportPak(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            TvShowEpisodePak::updateOrCreate(
                [
                    'title' => $episodeData['title'],
                    'season_id' => $episodeData['season_id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }


    // kids channels
    public function syncKidsChannel(Request $request)
    {
        $channelData = $request->input('data.kidschannel');

        $networks = $request->input(
            'data.content_networks',
            []
        );

        $kidschannel = KidsChannel::updateOrCreate(
            [
                'id' => $channelData['id']
            ],
            $channelData
        );

        KidsChannelContentNetwork::where(
            'show_id',
            $kidschannel->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $kidschannel->id)
            ->where('content_type', '6')
            ->delete();

        foreach ($networks as $network) {

            KidsChannelContentNetwork::create([
                'show_id' => $kidschannel->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $kidschannel->id,
                'network_id' => $network,
                'content_type' => '6'
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsChannelStatus(Request $request)
    {
        $id = $request->input('data.id');

        $kidschannel = KidsChannel::find(
            base64_decode($id)
        );

        if ($kidschannel) {

            $kidschannel->status =
                $kidschannel->status == 1 ? 0 : 1;

            $kidschannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsChannelDelete(Request $request)
    {
        $id = $request->input('data.id');

        $kidschannel = KidsChannel::find(
            base64_decode($id)
        );

        if ($kidschannel) {

            $kidschannel->deleted_at = time();

            $kidschannel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsChannelOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            KidsChannel::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // kids shows

    public function syncKidsShow(Request $request)
    {
        $showData = $request->input('data.kidsshow');

        KidsShow::updateOrCreate(
            [
                'id' => $showData['id']
            ],
            $showData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowStatus(Request $request)
    {
        $id = $request->input('data.id');


        $kidsshow = KidsShow::find(
            base64_decode($id)
        );

        if ($kidsshow) {

            $kidsshow->status =
                $kidsshow->status == 1 ? 0 : 1;

            $kidsshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowDelete(Request $request)
    {
        $id = $request->input('data.id');

        $kidsshow = KidsShow::find(
            base64_decode($id)
        );

        if ($kidsshow) {

            $kidsshow->deleted_at = time();

            $kidsshow->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            KidsShow::where('id', $id)
                ->update([
                    'order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // kids seasons
    public function syncKidsShowSeason(Request $request)
    {
        $seasonData = $request->input('data.season');

        KidShowsSeason::updateOrCreate(
            [
                'id' => $seasonData['id']
            ],
            $seasonData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowSeasonStatus(Request $request)
    {
        $season = KidShowsSeason::find(
            base64_decode($request->data['id'])
        );

        if ($season) {
            $season->status = $season->status == 1 ? 0 : 1;
            $season->save();
        }

        return response()->json(['status' => true]);
    }

    public function syncKidsShowSeasonDelete(Request $request)
    {
        $season = KidShowsSeason::find(
            base64_decode($request->data['id'])
        );

        if ($season) {

            $season->deleted_at = time();
            $season->save();

            KidshowsEpisode::where(
                'season_id',
                $season->id
            )->delete();
        }

        return response()->json(['status' => true]);
    }

    public function syncKidsShowSeasonOrder(Request $request)
    {
        foreach ($request->data['ids'] as $index => $id) {

            KidShowsSeason::where('id', $id)
                ->update([
                    'season_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    // kids episodesa
    public function syncKidsShowEpisode(Request $request)
    {
        $episodeData = $request->input('data.episode');
        
        KidshowsEpisode::updateOrCreate(
            [
                'id' => $episodeData['id']
            ],
            $episodeData
        );

        return response()->json([
            'status' => true
        ]);
    }


    public function syncKidsShowEpisodeStatus(Request $request)
    {

        $id = $request->input('data.id');
        $episode = KidshowsEpisode::find(
            base64_decode($id)
        );

        if ($episode) {
            $episode->status = $episode->status == '1' ? '0' : '1';
            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowEpisodeDelete(Request $request)
    {
        $episode = KidshowsEpisode::find(
            base64_decode($request->data['id'])
        );

        if ($episode) {
            $episode->deleted_at = time();
            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncKidsShowEpisodeOrder(Request $request)
    {
        foreach ($request->data['ids'] as $index => $id) {

            KidshowsEpisode::where('id', $id)
                ->update([
                    'episoade_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    // public function syncKidsShowEpisodePlaylistImport(Request $request){
    //     $data = $request->input('data');

    //     $playlistId = $data['playlist_id'];
    //     $type = $data['type'];
    //     $season_id  = $data['season_id'];

    //     $apiKey = 'AIzaSyBrsmSKZ5yG6BFkVHsHMxLCkSsvzaH7szk';
    //     $baseurl = "https://www.googleapis.com/youtube/v3/playlistItems?part=snippet&maxResults=50&playlistId={$playlistId}&key={$apiKey}";
    //     $nextPageToken = null;
        
    //     do {
    //         $url = $baseurl;
    //         if ($nextPageToken) {
    //             $url .= "&pageToken=" . $nextPageToken;
    //         }

    //         $ch = curl_init($url);
    
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //         curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    //         $response = curl_exec($ch);
    
    //         if(curl_errno($ch)) {
    //             $error_msg = curl_error($ch);
    //             curl_close($ch);
    //             return response()->json(['success' => false, 'error' => $error_msg], 500);
    //         }
    //         curl_close($ch);
            
    //         $data = json_decode($response, true);        

    //         if (!isset($data['items'])) break;

    //         foreach ($data['items'] as $key => $item) {    
    //             $snippet = $item['snippet'];
    //             $Episoade_Name = $snippet['title'] ?? null;
    //             $url = $snippet['resourceId']['videoId'] ?? null;

    //             if ($this->checkIsExist($Episoade_Name, $url) || trim($Episoade_Name) == 'Private video') {
    //                 continue;
    //             }

    //             $rawBannerUrl = $snippet['thumbnails']['high']['url'] ?? null;
    //             $cleanBannerUrl = $rawBannerUrl ? explode('?', $rawBannerUrl)[0] : null;
                        
    //             $episode = new KidshowsEpisode();

    //             $channel_number = KidshowsEpisode::whereNull('deleted_at')->count();
    //             $formated_number = $channel_number + 1;   

    //             $episode->Episoade_Name = $Episoade_Name;            
    //             $episode->episoade_image = $cleanBannerUrl;            
    //             $episode->episoade_description = $snippet['description'] ?? null;
    //             $episode->episoade_order = $formated_number;            
    //             $episode->season_id = $seson_id;            
    //             $episode->downloadable = 0;            
    //             $episode->type = $type;            
    //             $episode->status = 0;            
    //             $episode->source = 'Youtube';            
    //             $episode->url = $url;            
    //             $episode->skip_available = 0;                            
    //             $episode->playlist_id = $playlistId;
    //             $episode->save();             
    //         }

    //         $nextPageToken = $data['nextPageToken'] ?? null;                    
    //     } while ($nextPageToken); 
    //     return response()->json([
    //         'status' => true
    //     ]);
    // }


    public function syncKidsShowEpisodePlaylistImport(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            KidshowsEpisode::updateOrCreate(
                [
                    'id' => $episodeData['id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncKidsShowEpisodeCsvImport(Request $request)
    {
        $episodes = $request->input('data.episodes', []);

        foreach ($episodes as $episodeData) {

            KidshowsEpisode::updateOrCreate(
                [
                    'Episoade_Name' => $episodeData['Episoade_Name'],
                    'season_id' => $episodeData['season_id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }

    // languages
    public function syncLanguage(Request $request)
    {
        $languageData = $request->input('data.language');

        Language::updateOrCreate(
            [
                'id' => $languageData['id']
            ],
            $languageData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLanguageStatus(Request $request)
    {
        $id = $request->input('data.id');

        $language = Language::find(
            base64_decode($id)
        );

        if ($language) {

            $language->status =
                $language->status == '1' ? '0' : '1';

            $language->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLanguageDelete(Request $request)
    {
        $id = $request->input('data.id');

        $language = Language::find(
            base64_decode($id)
        );

        if ($language) {

            $language->deleted_at = time();

            $language->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLanguageOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            Language::where('id', $id)
                ->update([
                    'order_number' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // Rel channels
    public function syncRelChannel(Request $request)
    {
        $channelData = $request->input('data.channel');

        $networks = $request->input(
            'data.content_networks',
            []
        );

        $channel = RelChannel::updateOrCreate(
            [
                'id' => $channelData['id']
            ],
            $channelData
        );

        RelChannelContentNetwork::where(
            'show_id',
            $channel->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $channel->id)
            ->where('content_type', '7')
            ->delete();

        foreach ($networks as $network) {

            RelChannelContentNetwork::create([
                'show_id' => $channel->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $channel->id,
                'network_id' => $network,
                'content_type' => '7'
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelChannelStatus(Request $request)
    {
        $id = $request->input('data.id');

        $channel = RelChannel::find(
            base64_decode($id)
        );

        if ($channel) {

            $channel->status =
                $channel->status == 1 ? 0 : 1;

            $channel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelChannelDelete(Request $request)
    {
        $id = $request->input('data.id');

        $channel = RelChannel::find(
            base64_decode($id)
        );

        if ($channel) {

            $channel->deleted_at = time();

            $channel->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelChannelOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            RelChannel::where('id', $id)
                ->update([
                    'rel_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // Rel shows

    public function syncRelShow(Request $request)
    {
        $showData = $request->input('data.show');

        RelShow::updateOrCreate(
            [
                'id' => $showData['id']
            ],
            $showData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelShowStatus(Request $request)
    {
        $id = $request->input('data.id');

        $show = RelShow::find(
            base64_decode($id)
        );

        if ($show) {

            $show->status =
                $show->status == 1 ? 0 : 1;

            $show->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelShowDelete(Request $request)
    {
        $id = $request->input('data.id');

        $show = RelShow::find(
            base64_decode($id)
        );

        if ($show) {

            $show->deleted_at = time();

            $show->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelShowOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            RelShow::where('id', $id)
                ->update([
                    'rel_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // Rel episodes
    public function syncRelShowEpisode(Request $request)
    {
        $episodeData =
            $request->input('data.episode');

        RelShowsEpisode::updateOrCreate(
            [
                'id' => $episodeData['id']
            ],
            $episodeData
        );

        return response()->json([
            'status' => true
        ]);
    }


    public function syncRelShowEpisodeStatus(Request $request)
    {
        $id = $request->input('data.id');

        $episode = RelShowsEpisode::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->status =
                $episode->status == '1'
                    ? '0'
                    : '1';

            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncRelShowEpisodeDelete(Request $request)
    {
        $id = $request->input('data.id');

        $episode = RelShowsEpisode::find(
            base64_decode($id)
        );

        if ($episode) {

            $episode->deleted_at = time();

            $episode->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncRelShowEpisodeOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            RelShowsEpisode::where(
                'id',
                $id
            )->update([
                'episode_order' => $index + 1
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncRelShowEpisodePlaylistImport(Request $request)
    {
        $episodes = $request->input(
            'data.episodes',
            []
        );

        foreach ($episodes as $episodeData) {

            RelShowsEpisode::updateOrCreate(
                [
                    'id' => $episodeData['id']
                ],
                $episodeData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }



    // sports category
    public function syncSportsCategory(Request $request)
    {
        $categoryData = $request->input('data.category');

        $networks = $request->input(
            'data.content_networks',
            []
        );

        $category = SportsCategory::updateOrCreate(
            [
                'id' => $categoryData['id']
            ],
            $categoryData
        );

        SportCategoryContentNetwork::where(
            'sport_category_id',
            $category->id
        )->delete();

        DB::table('content_network_log')
            ->where('content_id', $category->id)
            ->where('content_type', '8')
            ->delete();

        foreach ($networks as $network) {

            SportCategoryContentNetwork::create([
                'sport_category_id' => $category->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $category->id,
                'network_id' => $network,
                'content_type' => '8'
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsCategoryStatus(Request $request)
    {
        $category = SportsCategory::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($category) {

            $category->status =
                $category->status == 1 ? 0 : 1;

            $category->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncSportsCategoryDelete(Request $request)
    {
        $category = SportsCategory::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($category) {

            $category->deleted_at = time();

            $category->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsCategoryOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            SportsCategory::where('id', $id)
                ->update([
                    'sports_cat_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // sports tournament
    public function syncSportsTournament(Request $request)
    {
        $tournamentData =
            $request->input('data.tournament');

        SportsTournament::updateOrCreate(
            [
                'id' => $tournamentData['id']
            ],
            $tournamentData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentStatus(Request $request)
    {
        $tournament = SportsTournament::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($tournament) {

            $tournament->status =
                $tournament->status == 1 ? 0 : 1;

            $tournament->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentDelete(Request $request)
    {
        $tournament = SportsTournament::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($tournament) {

            $tournament->deleted_at = time();

            $tournament->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            SportsTournament::where(
                'id',
                $id
            )->update([
                'sports_cat_order' => $index + 1
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    // sports seasons
    public function syncSportsTournamentSeason(Request $request)
    {
        $seasonData = $request->input('data.season');

        TournamentSeason::updateOrCreate(
            [
                'id' => $seasonData['id']
            ],
            $seasonData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentSeasonStatus(Request $request)
    {
        $season = TournamentSeason::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($season) {

            $season->status =
                $season->status == 1 ? 0 : 1;

            $season->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncSportsTournamentSeasonDelete(Request $request)
    {
        $season = TournamentSeason::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($season) {

            $season->deleted_at = time();

            $season->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentSeasonOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            TournamentSeason::where('id', $id)
                ->update([
                    'season_order' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // sports matches

    public function syncSportsTournamentMatch(Request $request)
    {
        $matchData = $request->input('data.match');

        TournamentMatches::updateOrCreate(
            [
                'id' => $matchData['id']
            ],
            $matchData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncSportsTournamentMatchStatus(Request $request)
    {
        $match = TournamentMatches::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($match) {

            $match->status =
                $match->status == 1 ? 0 : 1;

            $match->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncSportsTournamentMatchDelete(Request $request)
    {
        $match = TournamentMatches::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($match) {

            $match->deleted_at = time();

            $match->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncSportsTournamentMatchPlaylistImport(Request $request)
    {
        $matches = $request->input(
            'data.matches',
            []
        );

        foreach ($matches as $matchData) {

            TournamentMatches::updateOrCreate(
                [
                    'id' => $matchData['id']
                ],
                $matchData
            );
        }

        return response()->json([
            'status' => true
        ]);
    }


    // Laughter shows
    public function syncLaughterShow(Request $request)
    {
        $movieData = $request->input('data.movie');

        $networks = $request->input(
            'data.content_networks',
            []
        );

        $movie = Laughterhow::updateOrCreate(
            [
                'id' => $movieData['id']
            ],
            $movieData
        );

        LaugtershowContentNetwork::where(
            'movie_id',
            $movie->id
        )->delete();

        DB::table('content_network_log')->where('content_id', $movie->id)->where('content_type', $movie->content_type)->delete(); 

        foreach ($networks as $network) {

            LaugtershowContentNetwork::create([
                'movie_id' => $movie->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $movie->id,
                'network_id' => $network,
                'content_type' => $movie->content_type,                            
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLaughterShowStatus(Request $request)
    {
        $movie = Laughterhow::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($movie) {

            $movie->status =
                $movie->status == 1 ? 0 : 1;

            $movie->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncLaughterShowDelete(Request $request)
    {
        $movie = Laughterhow::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($movie) {

            $movie->deleted_at = time();

            $movie->save();

            LaugtershowContentNetwork::where(
                'movie_id',
                $movie->id
            )->delete();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLaughterShowOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            Laughterhow::where('id', $id)
                ->update([
                    'movie_order' => $index + 1,
                    'index' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncLaughterShowPlaylistImport(Request $request)
    {
        $movies = $request->input(
            'data.movies',
            []
        );

        $networks = $request->input(
            'data.content_networks',
            []
        );

        foreach ($movies as $movieData) {

            $movie = Laughterhow::updateOrCreate(
                [
                    'id' => $movieData['id']
                ],
                $movieData
            );

            LaugtershowContentNetwork::where(
                'movie_id',
                $movie->id
            )->delete();

            DB::table('content_network_log')->where('content_id', $movie->id)->where('content_type', $movie->content_type)->delete(); 

            foreach ($networks as $network) {

                LaugtershowContentNetwork::create([
                    'movie_id' => $movie->id,
                    'network_id' => $network
                ]);

                DB::table('content_network_log')->insert([
                    'content_id' => $movie->id,
                    'network_id' => $network,
                    'content_type' => $movie->content_type,                            
                ]);


            }
        }

        return response()->json([
            'status' => true
        ]);
    }


    // stage shows
    public function syncStageShow(Request $request)
    {
        $movieData = $request->input('data.movie');

        $networks = $request->input(
            'data.content_networks',
            []
        );

        $movie = StageshowPak::updateOrCreate(
            [
                'id' => $movieData['id']
            ],
            $movieData
        );

        StageshowPakContentNetwork::where(
            'movie_id',
            $movie->id
        )->delete();
        DB::table('content_network_log')->where('content_id', $movie->id)->where('content_type', $movie->content_type)->delete(); 

        foreach ($networks as $network) {

            StageshowPakContentNetwork::create([
                'movie_id' => $movie->id,
                'network_id' => $network
            ]);

            DB::table('content_network_log')->insert([
                'content_id' => $stage_show->id,
                'network_id' => $network,
                'content_type' => $stage_show->content_type,                            
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncStageShowStatus(Request $request)
    {
        $movie = StageshowPak::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($movie) {

            $movie->status =
                $movie->status == 1 ? 0 : 1;

            $movie->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncStageShowDelete(Request $request)
    {
        $movie = StageshowPak::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($movie) {

            $movie->deleted_at = time();

            $movie->save();

            StageshowPakContentNetwork::where(
                'movie_id',
                $movie->id
            )->delete();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncStageShowOrder(Request $request)
    {
        $ids = $request->input('data.ids', []);

        foreach ($ids as $index => $id) {

            StageshowPak::where('id', $id)
                ->update([
                    'movie_order' => $index + 1,
                    'index' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncStageShowPlaylistImport(Request $request)
    {
        $movies = $request->input(
            'data.movies',
            []
        );

        $networks = $request->input(
            'data.content_networks',
            []
        );

        foreach ($movies as $movieData) {

            $movie = StageshowPak::updateOrCreate(
                [
                    'id' => $movieData['id']
                ],
                $movieData
            );

            StageshowPakContentNetwork::where('movie_id',$movie->id)->delete();


            DB::table('content_network_log')->where('content_id', $movie->id)->where('content_type', $movie->content_type)->delete(); 


            foreach ($networks as $network) {

                StageshowPakContentNetwork::create([
                    'movie_id' => $movie->id,
                    'network_id' => $network
                ]);

                DB::table('content_network_log')->insert([
                    'content_id' => $movie->id,
                    'network_id' => $network,
                    'content_type' => $movie->content_type,                            
                ]);
            }
        }

        return response()->json([
            'status' => true
        ]);
    }


    // content networks
    public function syncContentNetwork(Request $request)
    {
        $networkData =
            $request->input('data.network');

        ContentNetwork::updateOrCreate(
            [
                'id' => $networkData['id']
            ],
            $networkData
        );

        return response()->json([
            'status' => true
        ]);
    }

    public function syncContentNetworkStatus(Request $request)
    {
        $network = ContentNetwork::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($network) {

            $network->status =
                $network->status == '1'
                    ? '0'
                    : '1';

            $network->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncContentNetworkContent(Request $request)
    {
        $network = ContentNetwork::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($network) {

            $network->is_content =
                $network->is_content == '1'
                    ? '0'
                    : '1';

            $network->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncContentNetworkDelete(Request $request)
    {
        $network = ContentNetwork::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($network) {

            $network->deleted_at = time();

            $network->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncContentNetworkOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            ContentNetwork::where(
                'id',
                $id
            )->update([
                'networks_order' => $index + 1
            ]);
        }

        return response()->json([
            'status' => true
        ]);
    }


    // genres
    public function syncGenre(Request $request)
    {
        $genreData = $request->input('data.genre');

        Genre::updateOrCreate(
            [
                'id' => $genreData['id']
            ],
            $genreData
        );

        return response()->json([
            'status' => true
        ]);
    }


    public function syncGenreStatus(Request $request)
    {
        $genre = Genre::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($genre) {

            $genre->status =
                $genre->status == '1'
                    ? '0'
                    : '1';

            $genre->save();
        }

        return response()->json([
            'status' => true
        ]);
    }


    public function syncGenreDelete(Request $request)
    {
        $genre = Genre::find(
            base64_decode(
                $request->input('data.id')
            )
        );

        if ($genre) {

            $genre->deleted_at = time();

            $genre->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function syncGenreOrder(Request $request)
    {
        $ids = $request->input(
            'data.ids',
            []
        );

        foreach ($ids as $index => $id) {

            Genre::where('id', $id)
                ->update([
                    'index' => $index + 1
                ]);
        }

        return response()->json([
            'status' => true
        ]);
    }
}
