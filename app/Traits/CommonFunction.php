<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use App\Models\Movie;
use App\Models\AdultMovie;
use App\Models\WebSeries;
use App\Models\TvChannel;
use App\Models\TvChannelPak;
use App\Models\KidsChannel;
use App\Models\TvShow;
use App\Models\TvShowPak;
use App\Models\KidsShow;
use App\Models\RelShow;
use App\Models\RelChannel;
use App\Models\SportsCategory;
use App\Models\StageShowPak;
use App\Models\Laughterhow;

trait CommonFunction
{
    /**
     * Get genres by content network.
     *
     * @param  int|string    $network_id  Required. Network id to filter content by.
     * @param  string|null   $data_for    Optional. One of: movies, webseries, tvshows,
     *                                    tvshowspak, kidchannels, religiouschannels,
     *                                    sports, stageshowspak, laughtershows, adultmovies.
     *                                    If null, all content types are checked.
     * @return array
     *
     * NOTE: user_id logic removed (not required here).
     * Instead of echoing JSON + exit, this simply returns a PHP array.
     * Caller can json_encode() it wherever needed (e.g. in the controller).
     */
    public function getGenreByContentNetwork($network_id, $data_for = null)
    {
        $movie_ids     = [];
        $sereis_ids    = [];
        $tvshow_ids    = [];
        $kid_ids       = [];
        $tvshowpak_ids = [];
        $rel_ids       = [];
        $sport_ids     = [];
        $stagepak_ids  = [];
        $laughter_ids  = [];
        $adult_ids     = [];

        if ($data_for == 'movies') {
            $ids = Movie::where('is_recent', 1)->get()->pluck('id')->toArray();
            $movie_ids = DB::table('movie_content_network')->whereIn('movie_id', $ids)->where('network_id', $network_id)->pluck('movie_id');
        } elseif ($data_for == 'webseries') {
            $sereis_ids = DB::table('web_series_content_network')->where('network_id', $network_id)->pluck('webseries_id');
        } elseif ($data_for == 'tvshows') {
            $ids = TvChannel::where('status', 1)->pluck('id')->toArray();
            $tvshow_ids = DB::table('tv_show_content_network')->where('network_id', $network_id)
                ->whereIn('show_id', $ids)
                ->pluck('show_id');
        } elseif ($data_for == 'tvshowspak') {
            $ids = TvChannelPak::where('status', 1)->pluck('id')->toArray();
            $tvshowpak_ids = DB::table('tv_show_pak_content_network')->where('network_id', $network_id)
                ->whereIn('show_id', $ids)
                ->pluck('show_id');
        } elseif ($data_for == 'kidchannels') {
            $ids = KidsChannel::where('status', 1)->pluck('id')->toArray();
            $kid_ids = DB::table('kids_channel_content_network')->where('network_id', $network_id)
                ->whereIn('show_id', $ids)
                ->pluck('show_id');
        } elseif ($data_for == 'religiouschannels') {
            $rel_ids = DB::table('rel_channel_content_network')->where('network_id', $network_id)->pluck('show_id');
        } elseif ($data_for == 'sports') {
            $sport_ids = DB::table('sports_category_content_network')->where('network_id', $network_id)->pluck('sport_category_id');
        } elseif ($data_for == 'stageshowspak') {
            $stagepak_ids = DB::table('state_show_pak_content_network')->where('network_id', $network_id)->pluck('movie_id');
        } elseif ($data_for == 'laughtershows') {
            $laughter_ids = DB::table('laugter_show_content_network')->where('network_id', $network_id)->pluck('movie_id');
        } elseif ($data_for == 'adultmovies') {
            $adult_ids = DB::table('adult_movie_content_network')->where('network_id', $network_id)->pluck('movie_id');
        } elseif ($data_for == null) {
            $movie_ids     = DB::table('movie_content_network')->where('network_id', $network_id)->pluck('movie_id');
            $sereis_ids    = DB::table('web_series_content_network')->where('network_id', $network_id)->pluck('webseries_id');
            $kid_ids       = DB::table('kids_channel_content_network')->where('network_id', $network_id)->pluck('show_id');
            $tvshow_ids    = DB::table('tv_show_content_network')->where('network_id', $network_id)->pluck('show_id');
            $tvshowpak_ids = DB::table('tv_show_pak_content_network')->where('network_id', $network_id)->pluck('show_id');
            $rel_ids       = DB::table('rel_channel_content_network')->where('network_id', $network_id)->pluck('show_id');
            $sport_ids     = DB::table('sports_category_content_network')->where('network_id', $network_id)->pluck('sport_category_id');
            $stagepak_ids  = DB::table('state_show_pak_content_network')->where('network_id', $network_id)->pluck('movie_id');
            $laughter_ids  = DB::table('laugter_show_content_network')->where('network_id', $network_id)->pluck('movie_id');
            $adult_ids     = DB::table('adult_movie_content_network')->where('network_id', $network_id)->pluck('movie_id');
        } else {
            return [
                'status'  => false,
                'message' => "Invalid 'data_for' use",
            ];
        }

        if (
            count($movie_ids) == 0 &&
            count($sereis_ids) == 0 &&
            count($tvshow_ids) == 0 &&
            count($tvshowpak_ids) == 0 &&
            count($kid_ids) == 0 &&
            count($rel_ids) == 0 &&
            count($sport_ids) == 0 &&
            count($stagepak_ids) == 0 &&
            count($laughter_ids) == 0 &&
            count($adult_ids) == 0
        ) {
            return [
                'status'  => false,
                'message' => 'No Content found with Content Id : ' . $network_id,
            ];
        }

        $allMovieGenres      = [];
        $allAdultMovieGenres = [];
        $allSeiersGenres     = [];
        $allTvShowGenres     = [];
        $allKidsGenres       = [];
        $allTvShowPaksGenres = [];
        $allRelGenres        = [];
        $allSportsGenres     = [];
        $allStagePakGenres   = [];
        $allLaughterGenres   = [];

        $finalArray = [];
        $channels   = [];

        /* ================= MOVIES ================= */
        if (count($movie_ids) > 0) {
            $genres = Movie::whereIn('id', $movie_ids)
                ->where('status', 1)
                ->pluck('genres')
                ->filter()
                ->toArray();

            $allMovieGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allMovieGenres);
        }

        /* ================= ADULT MOVIES ================= */
        if (count($adult_ids) > 0) {
            $genres = AdultMovie::whereIn('id', $adult_ids)
                ->where('status', 1)
                ->pluck('genres')
                ->filter()
                ->toArray();

            $allAdultMovieGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allAdultMovieGenres);
        }

        /* ================= WEB SERIES ================= */
        if (count($sereis_ids) > 0) {
            $genres = WebSeries::whereIn('id', $sereis_ids)
                ->where('status', 1)
                ->pluck('genres')
                ->filter()
                ->toArray();

            $allSeiersGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allSeiersGenres);
        }

        /* ================= TV SHOWS ================= */
        if (count($tvshow_ids) > 0) {
            $genres = TvShow::whereIn('tv_channel_id', $tvshow_ids)
                ->where('status', 1)
                ->pluck('genre')
                ->filter()
                ->toArray();

            $channels = TvChannel::whereIn('id', $tvshow_ids)->whereNull('deleted_at')->get()->toArray();

            $allTvShowGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allTvShowGenres);
        }

        /* ================= TV SHOWS PAK ================= */
        if (count($tvshowpak_ids) > 0) {
            $genres = TvShowPak::whereIn('tv_channel_id', $tvshowpak_ids)
                ->where('status', 1)
                ->pluck('genre')
                ->filter()
                ->toArray();

            $channels = TvChannelPak::whereIn('id', $tvshowpak_ids)->whereNull('deleted_at')->get()->toArray();

            $allTvShowPaksGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allTvShowPaksGenres);
        }

        /* ================= KIDS CHANNEL ================= */
        if (count($kid_ids) > 0) {
            $genres = KidsShow::whereIn('kid_channel_id', $kid_ids)
                ->where('status', 1)
                ->pluck('genre')
                ->filter()
                ->toArray();

            $channels = KidsChannel::whereIn('id', $kid_ids)->whereNull('deleted_at')->get()->toArray();

            $allKidsGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allKidsGenres);
        }

        /* ================= RELIGIOUS CHANNELS ================= */
        if (count($rel_ids) > 0) {
            $genres = RelShow::whereIn('channel_id', $rel_ids)
                ->where('status', 1)
                ->pluck('genre')
                ->filter()
                ->toArray();

            $channels = RelChannel::whereIn('id', $rel_ids)->get()->toArray();

            $allRelGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allRelGenres);
        }

        /* ================= SPORTS ================= */
        if (count($sport_ids) > 0) {
            $genres = SportsCategory::whereIn('id', $sport_ids)
                ->where('status', 1)
                ->pluck('genre')
                ->filter()
                ->toArray();

            $allSportsGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allSportsGenres);
        }

        /* ================= STAGE SHOWS PAK ================= */
        if (count($stagepak_ids) > 0) {
            $genres = StageShowPak::whereIn('id', $stagepak_ids)
                ->where('status', 1)
                ->pluck('genres')
                ->filter()
                ->toArray();

            $allStagePakGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allStagePakGenres);
        }

        /* ================= LAUGHTER SHOWS ================= */
        if (count($laughter_ids) > 0) {
            $genres = Laughterhow::whereIn('id', $laughter_ids)
                ->where('status', 1)
                ->pluck('genres')
                ->filter()
                ->toArray();

            $allLaughterGenres = collect($genres)
                ->flatMap(fn($genre) => array_map('trim', explode(',', $genre)))
                ->unique()
                ->values()
                ->toArray();

            $finalArray = array_merge($finalArray, $allLaughterGenres);
        }

        /* ================= FINAL UNIQUE LIST ================= */
        $finalArray = array_values(array_unique($finalArray));

        if (count($finalArray) > 0) {
            if (
                $data_for == 'tvshows' ||
                $data_for == 'tvshowspak' ||
                $data_for == 'kidchannels' ||
                $data_for == 'religiouschannels'
            ) {
                return [
                    'status'   => true,
                    'channels' => $channels,
                    'genres'   => $finalArray,
                ];
            }

            return [
                'status' => true,
                'genres' => $finalArray,
            ];
        }

        return [
            'status'  => false,
            'message' => 'No Genre Found !',
        ];
    }

    /**
     * Get all contents of a network (paginated).
     *
     * @param  int|string   $network_id     Required. Network id to filter content by.
     * @param  string|null  $data_for       Optional. One of: movies, webseries, tvshows,
     *                                      tvshowspak, kidchannels, religiouschannels,
     *                                      sports, stageshowspak, laughtershows, adultmovies.
     * @param  string|null  $genre          Optional. Genre filter passed down to detail helpers.
     * @param  int|string|null $tv_channel_id  Optional. Channel filter for tvshow-like content.
     * @param  int|null     $page           Optional. Page number for pagination. If null, no pagination is applied.
     * @param  int          $records        Optional. Records per page (default 20).
     * @return \Illuminate\Http\JsonResponse
     *
     * NOTE: user_id logic removed (not required here).
     * All inputs now come via method arguments instead of the raw POST body / $_GET.
     */
    public function getAllContentsOfNetworkNew($network_id, $data_for = null, $genre = null, $tv_channel_id = null, $page = null, $records = 20)
    {
        $limit  = is_numeric($records) ? (int) $records : 20;
        $page   = is_numeric($page) ? (int) $page : null;
        $offset = $page ? ($page - 1) * $limit : 0;

        $contents = DB::table('content_network_log')
            ->where('network_id', $network_id);

        if ($data_for == 'movies') {
            $contents = $contents->where('content_type', 1);
        } elseif ($data_for == 'webseries') {
            $contents = $contents->where('content_type', 2);
        } elseif ($data_for == 'tvshows') {
            $contents = $contents->where('content_type', 4);
        } elseif ($data_for == 'tvshowspak') {
            $contents = $contents->where('content_type', 5);
        } elseif ($data_for == 'kidchannels') {
            $contents = $contents->where('content_type', 6);
        } elseif ($data_for == 'religiouschannels') {
            $contents = $contents->where('content_type', 7);
        } elseif ($data_for == 'sports') {
            $contents = $contents->where('content_type', 8);
        } elseif ($data_for == 'stageshowspak') {
            $contents = $contents->where('content_type', 9);
        } elseif ($data_for == 'laughtershows') {
            $contents = $contents->where('content_type', 10);
        } elseif ($data_for == 'adultmovies') {
            $contents = $contents->where('content_type', 11);
        }

        $contents = $contents->get();

        $content_sliders = DB::table('content_network_slider')
            ->where('content_network_id', $network_id)
            ->where('status', 1)
            ->whereNull('deleted_at');

        if ($data_for == 'movies') {
            $content_sliders = $content_sliders->where('slider_for', 'movies');
        } elseif ($data_for == 'webseries') {
            $content_sliders = $content_sliders->where('slider_for', 'webseries');
        } elseif ($data_for == 'tvshows') {
            $content_sliders = $content_sliders->where('slider_for', 'tvshows');
        } elseif ($data_for == 'tvshowspak') {
            $content_sliders = $content_sliders->where('slider_for', 'tvshowspak');
        } elseif ($data_for == 'kidchannels') {
            $content_sliders = $content_sliders->where('slider_for', 'kidchannels');
        } elseif ($data_for == 'religiouschannels') {
            $content_sliders = $content_sliders->where('slider_for', 'religiouschannels');
        } elseif ($data_for == 'sports') {
            $content_sliders = $content_sliders->where('slider_for', 'sports');
        } elseif ($data_for == 'stageshowspak') {
            $content_sliders = $content_sliders->where('slider_for', 'stageshowspak');
        } elseif ($data_for == 'laughtershows') {
            $content_sliders = $content_sliders->where('slider_for', 'laughtershows');
        } elseif ($data_for == 'adultmovies') {
            $content_sliders = $content_sliders->where('slider_for', 'adultmovies');
        }

        $content_sliders = $content_sliders->get();

        // Human readable labels per content_type, used by the frontend
        // to render a "Type" column / filter without guessing.
        $typeLabels = [
            1  => 'Movies',
            2  => 'Web Series',
            4  => 'TV Shows',
            5  => 'TV Shows Pak',
            6  => 'Kids Channels',
            7  => 'Religious Channels',
            8  => 'Sports',
            9  => 'Stage Shows Pak',
            10 => 'Laughter Shows',
            11 => 'Adult Movies',
        ];

        $jsonData = [];
        foreach ($contents as $key => $content) {
            # for movies
            if ($content->content_type == 1) {
                $newRow = $this->getMovieDetailsById($content->content_id, $genre, $data_for);
                if ($newRow != "") {
                    $newRow['content_type_label'] = $typeLabels[1];
                    $jsonData[] = $newRow;
                }
            }
            # for series
            elseif ($content->content_type == 2) {
                $newRow = $this->getSeriesDetailsById($content->content_id, $genre);
                if ($newRow != "") {
                    $newRow['content_type_label'] = $typeLabels[2];
                    $jsonData[] = $newRow;
                }
            } elseif ($content->content_type == 4) {
                $tvShows = $this->getTvShowsDetailsById($content->content_id, $genre, $tv_channel_id);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[4];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 5) {
                $tvShows = $this->getTvShowsPakDetailsById($content->content_id, $genre, $tv_channel_id);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[5];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 6) {
                $tvShows = $this->getKidShowsDetailsById($content->content_id, $genre, $tv_channel_id);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[6];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 7) {
                $tvShows = $this->getRelDetailsById($content->content_id, $genre, $tv_channel_id);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[7];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 8) {
                $tvShows = $this->getSportDetailsById($content->content_id, $genre);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[8];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 9) {
                $tvShows = $this->getStagePaktDetailsById($content->content_id, $genre);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[9];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 10) {
                $tvShows = $this->getLaughterDetailsById($content->content_id, $genre);
                if (count($tvShows) > 0) {
                    foreach ($tvShows as $show) {
                        $show['content_type_label'] = $typeLabels[10];
                        $jsonData[] = $show;
                    }
                }
            } elseif ($content->content_type == 11) {
                $newRow = $this->getAdultMovieDetailsById($content->content_id, $genre);
                if ($newRow != "") {
                    $newRow['content_type_label'] = $typeLabels[11];
                    $jsonData[] = $newRow;
                }
            }
        }

        $total = count($jsonData);

        usort($jsonData, function ($a, $b) use ($data_for) {
            if ($data_for === 'movies') {
                return ($a['recent_index']) <=> ($b['recent_index']);
            }

            if ($data_for === 'webseries') {
                return ($a['series_order']) <=> ($b['series_order']);
            }

            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });

        if ($page) {
            $pagedData = array_slice($jsonData, $offset, $limit);

            $response = [
                'status'          => true,
                'total'           => $total,
                'page_total'      => count($pagedData),
                'current_page'    => $page,
                'per_page'        => $limit,
                'last_page'       => ceil($total / $limit),
                'content_sliders' => $content_sliders,
                'data'            => $pagedData,
            ];
        } else {
            $response = [
                'status'          => true,
                'total'           => $total,
                'content_sliders' => $content_sliders,
                'data'            => $jsonData,
            ];
        }

        return response()->json($response);
    }


    protected function getMovieDetailsById($id, $genre=null, $data_for = null){

        $query = Movie::where('deleted_at', null)->where('id', $id) 
        ->where('status', 1);
        
        
        
        $query = $query->with('networks');
        

        if (!empty($genre)) {
            $query->where('genres', 'LIKE', '%' . $genre . '%');
        }

        $movie = $query->first();

        if ($movie) {
            return $movie;
        }
        else{
            return "";
        }
    }
    
    protected function getAdultMovieDetailsById($id, $genre=null){

        $query = AdultMovie::where('deleted_at', null)->where('id', $id) 
        ->where('status', 1)  
        //->where('is_recent', 1)     
        ->with('networks');
        

        if (!empty($genre)) {
            $query->where('genres', 'LIKE', '%' . $genre . '%');
        }

        $movie = $query->first();

        if ($movie) {
            return $movie;
        }
        else{
            return "";
        }
    }
    

    protected function getTvShowsDetailsById($id, $genre = null, $tv_channel_id = null){
        $query = TvShow::where('status', 1) 
            ->where('deleted_at', null)
            ->where('tv_channel_id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genre', 'LIKE', '%' . $genre . '%');
        }

        if (!empty($tv_channel_id)) {
            $query->where('tv_channel_id', $tv_channel_id);
        }

        return $query->get(); // return all shows directly
    }

    protected function getTvShowsPakDetailsById($id, $genre = null, $tv_channel_id = null){
        $query = TvShowPak::where('status', 1)
            ->where('deleted_at', null)
            ->where('tv_channel_id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genre', 'LIKE', '%' . $genre . '%');
        }

        if (!empty($tv_channel_id)) {
            $query->where('tv_channel_id', $tv_channel_id);
        }

        return $query->get(); // return all shows directly
    }

    protected function getKidShowsDetailsById($id, $genre = null, $tv_channel_id = null){
        $query = KidsShow::where('status', 1)
            ->where('deleted_at', null)
            ->where('kid_channel_id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genre', 'LIKE', '%' . $genre . '%');
        }

        if (!empty($tv_channel_id)) {
            $query->where('kid_channel_id', $tv_channel_id);
        }


        return $query->get(); // return all shows directly
    }

    protected function getRelDetailsById($id, $genre = null, $tv_channel_id = null){
        $query = RelShow::where('status', 1)
            ->where('deleted_at', null)
            ->where('channel_id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genre', 'LIKE', '%' . $genre . '%');
        }

        if (!empty($tv_channel_id)) {
            $query->where('channel_id', $tv_channel_id);
        }

        return $query->get(); // return all shows directly
    }

    protected function getSportDetailsById($id, $genre = null){
        $query = SportsCategory::where('status', 1)
            ->where('deleted_at', null)
            ->where('id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genre', 'LIKE', '%' . $genre . '%');
        }

        return $query->get(); // return all shows directly
    }

    protected function getStagePaktDetailsById($id, $genre = null){
        $query = SportsCategory::where('status', 1)
            ->where('deleted_at', null)
            ->where('id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genres', 'LIKE', '%' . $genre . '%');
        }

        return $query->get(); // return all shows directly
    }

    protected function getLaughterDetailsById($id, $genre = null){
        $query = SportsCategory::where('status', 1)
            ->where('deleted_at', null)
            ->where('id', $id); // network_id refers to channel id here            

        if (!empty($genre)) {
            $query->where('genres', 'LIKE', '%' . $genre . '%');
        }

        return $query->get(); // return all shows directly
    }


    protected function getSeriesDetailsById($id, $genre=null){        

        $query = WebSeries::where('status', 1)->where('deleted_at', null)->where('id', $id) 
        ->where('status', 1)              
        ->with('networks');

        if (!empty($genre)) {
            $query->where('genres', 'LIKE', '%' . $genre . '%');
        }


        // $query = $query->paginate($limit, ['*'], 'page', $page);


        $series = $query->first();

        if ($series) {
            return $series;
        }
        else{
            return "";
        }        
        exit;
    }
}