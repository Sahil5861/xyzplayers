<?php 

use App\Http\Controllers\SyncController;
use App\Http\Controllers\SyncUserController;
use App\Http\Controllers\SyncPlanController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;


Route::get('/', function(){
    return response()->json([
        'mesage' => "Syncing working !"
    ]);
});


// for zx24 syn user
Route::post('/user', [SyncUserController::class, 'addUser']);
Route::post('/package-plan', [SyncPlanController::class, 'packagePlan']);
Route::post('/update-plan', [SyncPlanController::class, 'updatePlan']);
Route::post('/subscription', [SyncPlanController::class, 'subscription']);


// Movies
Route::post('/movie', [SyncController::class, 'syncMovies']);
Route::post('/movie-update-status', [SyncController::class, 'syncMovieStatus']);
Route::post('/movie-update-recent-status', [SyncController::class, 'syncMovieRecentStatus']);
Route::post('/movie-update-order', [SyncController::class, 'syncMovieUpdateOrder']);
Route::post('/movie-delete', [SyncController::class, 'syncMovieDelete']);
Route::post('/movie-import', [SyncController::class, 'syncMovieImport']);
Route::post('/movie-import-csv', [SyncController::class, 'syncMovieImportCsv']);
Route::post('/movie-delete-multi', [SyncController::class, 'syncMovieDeleteMulti']);
Route::post('/movie-update-multi', [SyncController::class, 'syncMovieUpdateMulti']);
Route::post('/movie-update-recent-order', [SyncController::class, 'syncMovieRecentOrder']);
Route::post('/movie-update-recent-sd-order', [SyncController::class, 'syncMovieRecentSDOrder']);

// Live Channels
Route::post('/channel', [SyncController::class, 'syncChannel']);
Route::post('/channel-delete', [SyncController::class, 'syncChannelDelete']);
Route::post('/channel-update-status', [SyncController::class, 'syncChannelStatus']);
Route::post('/channel-import-csv', [SyncController::class, 'syncChannelImportCsv']);
Route::post('/channel-swap-number', [SyncController::class, 'syncChannelSwapNumber']);
Route::post('/channel-save-order', [SyncController::class, 'syncChannelSaveOrder']);

// webseries
Route::post('/webseries', [SyncController::class, 'syncWebSeries']);
Route::post('/webseries-delete', [SyncController::class, 'syncWebSeriesDelete']);
Route::post('/webseries-update-status', [SyncController::class, 'syncWebSeriesStatus']);
Route::post('/webseries-update-order', [SyncController::class, 'syncWebSeriesOrder']);
Route::post('/webseries-slider-status', [SyncController::class, 'syncWebSeriesSliderStatus']);
Route::post('/webseries-slider', [SyncController::class, 'syncWebSeriesSlider']);
Route::post('/webseries-slider-delete', [SyncController::class, 'syncWebSeriesSliderDelete']);

// webseries season
Route::post('/webseries-season', [SyncController::class, 'syncWebSeriesSeason']);
Route::post('/webseries-season-delete', [SyncController::class, 'syncWebSeriesSeasonDelete']);
Route::post('/webseries-season-order', [SyncController::class, 'syncWebSeriesSeasonOrder']);
Route::post('/webseries-season-status', [SyncController::class, 'syncWebSeriesSeasonStatus']);


// webseries episode
Route::post('/webseries-episode', [SyncController::class, 'syncWebSeriesEpisode']);
Route::post('/webseries-episode-delete', [SyncController::class, 'syncWebSeriesEpisodeDelete']);
Route::post('/webseries-episode-order', [SyncController::class, 'syncWebSeriesEpisodeOrder']);
Route::post('/webseries-episode-status', [SyncController::class, 'syncWebSeriesEpisodeStatus']);
Route::post('/webseries-episode-playlist-import', [SyncController::class, 'syncEpisodePlaylistImport']);
Route::post('/webseries-episode-csv-import', [SyncController::class, 'syncEpisodeCsvImport']);


// tv shows channels
Route::post('/tv-channel', [SyncController::class, 'syncTvChannel']);
Route::post('/tv-channel-status', [SyncController::class, 'syncTvChannelStatus']);
Route::post('/tv-channel-delete', [SyncController::class, 'syncTvChannelDelete']);
Route::post('/tv-channel-order', [SyncController::class, 'syncTvChannelOrder']);


// tv shows
Route::post('/tv-show', [SyncController::class, 'syncTvShow']);
Route::post('/tv-show-delete', [SyncController::class, 'syncTvShowDelete']);
Route::post('/tv-show-status', [SyncController::class, 'syncTvShowStatus']);
Route::post('/tv-show-order', [SyncController::class, 'syncTvShowOrder']);

// tv show seasons
Route::post('/tv-show-season', [SyncController::class, 'syncTvShowSeason']);
Route::post('/tv-show-season-status', [SyncController::class, 'syncTvShowSeasonStatus']);
Route::post('/tv-show-season-delete', [SyncController::class, 'syncTvShowSeasonDelete']);
Route::post('/tv-show-season-order', [SyncController::class, 'syncTvShowSeasonOrder']);

// tv show episodes
Route::post('/tv-show-episode', [SyncController::class, 'syncTvShowEpisode']);
Route::post('/tv-show-episode-status', [SyncController::class, 'syncTvShowEpisodeStatus']);
Route::post('/tv-show-episode-delete', [SyncController::class, 'syncTvShowEpisodeDelete']);
Route::post('/tv-show-episode-order', [SyncController::class, 'syncTvShowEpisodeOrder']);
Route::post('/tv-show-episode-playlist-import', [SyncController::class, 'syncTvShowEpisodePlaylistImport']);
Route::post('/tv-show-episode-csv-import', [SyncController::class, 'syncTvShowEpisodeCsvImport']);




// tv shows channels pak
Route::post('/tv-channel-pak', [SyncController::class, 'syncTvChannelPak']);
Route::post('/tv-channel-pak-status', [SyncController::class, 'syncTvChannelStatusPak']);
Route::post('/tv-channel-pak-delete', [SyncController::class, 'syncTvChannelDeletePak']);
Route::post('/tv-channel-pak-order', [SyncController::class, 'syncTvChannelOrderPak']);

// tv shows
Route::post('/tv-show-pak', [SyncController::class, 'syncTvShowPak']);
Route::post('/tv-show-pak-delete', [SyncController::class, 'syncTvShowDeletePak']);
Route::post('/tv-show-pak-status', [SyncController::class, 'syncTvShowStatusPak']);
Route::post('/tv-show-pak-order', [SyncController::class, 'syncTvShowOrderPak']);

// tv show seasons pak
Route::post('/tv-show-pak-season', [SyncController::class, 'syncTvShowPakSeason']);
Route::post('/tv-show-pak-season-status', [SyncController::class, 'syncTvShowPakSeasonStatus']);
Route::post('/tv-show-pak-season-delete', [SyncController::class, 'syncTvShowPakSeasonDelete']);
Route::post('/tv-show-pak-season-order', [SyncController::class, 'syncTvShowPakSeasonOrder']);

// tv show episodes pak
Route::post('/tv-show-pak-episode', [SyncController::class, 'syncTvShowEpisodePak']);
Route::post('/tv-show-pak-episode-status', [SyncController::class, 'syncTvShowEpisodeStatusPak']);
Route::post('/tv-show-pak-episode-delete', [SyncController::class, 'syncTvShowEpisodeDeletePak']);
Route::post('/tv-show-pak-episode-order', [SyncController::class, 'syncTvShowEpisodeOrderPak']);
Route::post('/tv-show-pak-episode-playlist-import', [SyncController::class, 'syncTvShowEpisodePlaylistImportPak']);
Route::post('/tv-show-pak-episode-csv-import', [SyncController::class, 'syncTvShowEpisodeCsvImportPak']);


// kids channel
Route::post('/kids-channel', [SyncController::class, 'syncKidsChannel']);
Route::post('/kids-channel-status', [SyncController::class, 'syncKidsChannelStatus']);
Route::post('/kids-channel-delete', [SyncController::class, 'syncKidsChannelDelete']);
Route::post('/kids-channel-order', [SyncController::class, 'syncKidsChannelOrder']);

// kids shows
Route::post('/kids-show', [SyncController::class, 'syncKidsShow']);
Route::post('/kids-show-status', [SyncController::class, 'syncKidsShowStatus']);
Route::post('/kids-show-delete', [SyncController::class, 'syncKidsShowDelete']);
Route::post('/kids-show-order', [SyncController::class, 'syncKidsShowOrder']);

// kids sheasons
Route::post('/kids-show-season', [SyncController::class, 'syncKidsShowSeason']);
Route::post('/kids-show-season-status', [SyncController::class, 'syncKidsShowSeasonStatus']);
Route::post('/kids-show-season-delete', [SyncController::class, 'syncKidsShowSeasonDelete']);
Route::post('/kids-show-season-order', [SyncController::class, 'syncKidsShowSeasonOrder']);

// kids episodes
Route::post('/kids-show-episode', [SyncController::class, 'syncKidsShowEpisode']);
Route::post('/kids-show-episode-status', [SyncController::class, 'syncKidsShowEpisodeStatus']);
Route::post('/kids-show-episode-delete', [SyncController::class, 'syncKidsShowEpisodeDelete']);
Route::post('/kids-show-episode-order', [SyncController::class, 'syncKidsShowEpisodeOrder']);
Route::post('/kids-show-episode-playlist-import', [SyncController::class, 'syncKidsShowEpisodePlaylistImport']);
Route::post('/kids-show-episode-csv-import', [SyncController::class, 'syncKidsShowEpisodeCsvImport']);


// languages
Route::post('/language', [SyncController::class, 'syncLanguage']);
Route::post('/language-status', [SyncController::class, 'syncLanguageStatus']);
Route::post('/language-delete', [SyncController::class, 'syncLanguageDelete']);
Route::post('/language-order', [SyncController::class, 'syncLanguageOrder']);


// Rel channel
Route::post('/rel-channel', [SyncController::class, 'syncRelChannel']);
Route::post('/rel-channel-status', [SyncController::class, 'syncRelChannelStatus']);
Route::post('/rel-channel-delete', [SyncController::class, 'syncRelChannelDelete']);
Route::post('/rel-channel-order', [SyncController::class, 'syncRelChannelOrder']);

// rel shows
Route::post('/rel-show', [SyncController::class, 'syncRelShow']);
Route::post('/rel-show-status', [SyncController::class, 'syncRelShowStatus']);
Route::post('/rel-show-delete', [SyncController::class, 'syncRelShowDelete']);
Route::post('/rel-show-order', [SyncController::class, 'syncRelShowOrder']);

// rel episodes
Route::post('/rel-show-episode', [SyncController::class, 'syncRelShowEpisode']);
Route::post('/rel-show-episode-status', [SyncController::class, 'syncRelShowEpisodeStatus']);
Route::post('/rel-show-episode-delete', [SyncController::class, 'syncRelShowEpisodeDelete']);
Route::post('/rel-show-episode-order', [SyncController::class, 'syncRelShowEpisodeOrder']);
Route::post('/rel-show-episode-playlist-import', [SyncController::class, 'syncRelShowEpisodePlaylistImport']);


// sports category
Route::post('/sports-category', [SyncController::class, 'syncSportsCategory']);
Route::post('/sports-category-status', [SyncController::class, 'syncSportsCategoryStatus']);
Route::post('/sports-category-delete', [SyncController::class, 'syncSportsCategoryDelete']);
Route::post('/sports-category-order', [SyncController::class, 'syncSportsCategoryOrder']);

// sports tournament
Route::post('/sports-tournament', [SyncController::class, 'syncSportsTournament']);
Route::post('/sports-tournament-status', [SyncController::class, 'syncSportsTournamentStatus']);
Route::post('/sports-tournament-delete', [SyncController::class, 'syncSportsTournamentDelete']);
Route::post('/sports-tournament-order', [SyncController::class, 'syncSportsTournamentOrder']);


// sports seasons
Route::post('/sports-tournament-season', [SyncController::class, 'syncSportsTournamentSeason']);
Route::post('/sports-tournament-season-status', [SyncController::class, 'syncSportsTournamentSeasonStatus']);
Route::post('/sports-tournament-season-delete', [SyncController::class, 'syncSportsTournamentSeasonDelete']);
Route::post('/sports-tournament-season-order', [SyncController::class, 'syncSportsTournamentSeasonOrder']);

// sports matches
Route::post('/sports-tournament-match', [SyncController::class, 'syncSportsTournamentMatch']);
Route::post('/sports-tournament-match-status', [SyncController::class, 'syncSportsTournamentMatchStatus']);
Route::post('/sports-tournament-match-delete', [SyncController::class, 'syncSportsTournamentMatchDelete']);
Route::post('/sports-tournament-match-order', [SyncController::class, 'syncSportsTournamentMatchOrder']);
Route::post('/sports-tournament-match-playlist-import', [SyncController::class, 'syncSportsTournamentMatchPlaylistImport']);


// laughter shows
Route::post('/laughter-show', [SyncController::class, 'syncLaughterShow']);
Route::post('/laughter-show-status', [SyncController::class, 'syncLaughterShowStatus']);
Route::post('/laughter-show-delete', [SyncController::class, 'syncLaughterShowDelete']);
Route::post('/laughter-show-order', [SyncController::class, 'syncLaughterShowOrder']);
Route::post('/laughter-show-playlist-import', [SyncController::class, 'syncLaughterShowPlaylistImport']);


// satge shows
Route::post('/stage-show', [SyncController::class, 'syncStageShow']);
Route::post('/stage-show-status', [SyncController::class, 'syncStageShowStatus']);
Route::post('/stage-show-delete', [SyncController::class, 'syncStageShowDelete']);
Route::post('/stage-show-order', [SyncController::class, 'syncStageShowOrder']);
Route::post('/stage-show-playlist-import', [SyncController::class, 'syncStageShowPlaylistImport']);

// content network
Route::post('/content-network', [SyncController::class, 'syncContentNetwork']);
Route::post('/content-network-status', [SyncController::class, 'syncContentNetworkStatus']);
Route::post('/content-network-content', [SyncController::class, 'syncContentNetworkContent']);
Route::post('/content-network-delete', [SyncController::class, 'syncContentNetworkDelete']);
Route::post('/content-network-order', [SyncController::class, 'syncContentNetworkOrder']);

// genres
Route::post('/genre', [SyncController::class, 'syncGenre']);
Route::post('/genre-status', [SyncController::class, 'syncGenreStatus']);
Route::post('/genre-delete', [SyncController::class, 'syncGenreDelete']);
Route::post('/genre-order', [SyncController::class, 'syncGenreOrder']);
