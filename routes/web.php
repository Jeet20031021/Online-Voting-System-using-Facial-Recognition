<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FetchController;
use App\Http\Controllers\VoterController;
use App\Http\Middleware\AuthAdmin;
use App\Http\Middleware\LoginMiddleware;
use App\Http\Middleware\AuthVoter;
use App\Http\Middleware\LoginVoter;
use App\Http\Controllers\ElectionController;
use App\Http\Middleware\VoteCastingBefore;
use App\Http\Middleware\AuthAuthenticate;


// Page Controller 
Route::controller(PageController::class)->group(function(){
    Route::get('/', 'home')->name('home');
    Route::get('/New', 'newPage')->name('neeew');
    Route::get('/Voter Login', 'login_voter')->name('vlog');
    Route::get('/Data', 'data_json');
    Route::get('/Forms','ssg')->middleware(AuthVoter::class)->name('f');
    Route::get('/Search Details', 'search_details')->name('sd');
    Route::get('/Show', 'show_btn')->name('show');
    Route::get('/Check', 'mad');
    Route::post('/Authentication', 'compare')->name('compareFace')->middleware(AuthVoter::class);
    Route::post('/Admin/Party Delete', 'deleteParty')->name('deP');
});


// Fetch Controller
Route::controller(FetchController::class)->group(function(){
    Route::get('/Voter Details/{id}', 'details')->name('details');
    Route::get('/Voter Download', 'down')->name('download');
});



// Admin Controller Login Pages
Route::prefix('/Admin')->group(function(){
    Route::controller(AdminController::class)->group(function(){
    Route::get('/Login', 'login_page')->middleware(LoginMiddleware::class)->name('login');
    // Route::post('/Submit', 'submit')->middleware(LoginMiddleware::class)->name('sub');
    Route::post('/Submit', 'newSubmit')->middleware(LoginMiddleware::class)->name('asub');
    Route::post('/Api OTP Verify', 'verfiyOTPNEW')->name('yesOTP');
});
});


// Admin Controller Dashboard Pages
Route::prefix('/Admin')->group(function(){
    Route::controller(AdminController::class)->group(function(){
        Route::middleware(AuthAdmin::class)->group(function(){
            Route::get('/Dashboard','dashboard')->name('dashboard');
            Route::get('/Logout','logout')->name('log_out');
            Route::get('/New Register', 'new_reg')->name('newRegi');
            Route::post('/Form Submit', 'formSub')->name('forms');
            Route::get('/New Party Register', 'party_reg')->name('party');
            Route::post('/Party Submit', 'sub_party')->name('forms_party');
            Route::get('/Show Party', 'sh_par')->name('showP');
            Route::get('/Get Party', 'get_party_data')->name('gD');
        });
    });
});


// Election Controller
Route::prefix('/Admin')->group(function(){
    Route::controller(ElectionController::class)->group(function(){
        Route::middleware(AuthAdmin::class)->group(function(){
            Route::get('/New Election', 'new_Ele_Page')->name('elePage');
            Route::get('/Show Current Election', 'showCurrentElectionPage')->name('shCE');
            Route::get('/C Election', 'getCE')->name('getCE');
            Route::get('/Add Candidate Page', 'showCandidatePage')->name('sCP');
            Route::get('/Get Election', 'getEle')->name('getELE');
            Route::get('/Get Candidate Constituency/{id}', 'getCONT')->name('getCONT');
            Route::get('/Get Party Data', 'getPA')->name('forE');
            Route::post('/Submit Candidate', 'sCandidate')->name('sCand');
            Route::get('/Past Bye Election', 'pastBE')->name('pastBE');
            Route::get('/Past Bye Election Data', 'showpastBE')->name('spBE');
            Route::get('/Past Assembly Election', 'pastAS')->name('pastAS');
            Route::get('/Past Assembly Election Data', 'showPastDATA')->name('pastSA');
            Route::get('/Past Parlimentary Election', 'pastPAL')->name('pastPAL');
            Route::get('/Past Parlimentary Election Data', 'pastPALShow')->name('pastDATA');
            Route::get('/Show Candidate', 'showCandidate')->name('showcan');
            Route::get('/Show Candidate Info', 'info_data')->name('info_data');
            Route::get('/Show Candidate Constituency Infomation/{id}', 'conss_info')->name('con_info');
            Route::get('/Show Election Candidate/{id}', 'showElection')->name('ES');
            Route::post('/Show Election Candidate Constituency', 'showCCon')->name('Ccan');
            Route::post('/Show Election Party Candidate Constituency', 'partyCON')->name('partyCON');
        });
    });
});


// Voter Controller
Route::prefix('/Voter')->group(function(){
    Route::controller(VoterController::class)->group(function(){
        Route::get('/Login', 'login_page')->name('log_voter')->middleware(LoginVoter::class);
        Route::post('/Submit', 'log_cred')->name('vLog');
        // Route::post('/Verify OTP', 'verify_OTP')->name('vOtp');
        Route::get('/Dashboard', 'dash')->name('Vdash')->middleware(AuthVoter::class);
        Route::get('/Logout', 'voter_logout')->name('vLogout')->middleware(AuthVoter::class);
        Route::get('/Authenticate', 'auth_page')->name('authP')->middleware(AuthAuthenticate::class);
        Route::get('/Vote Casting Page', 'votecastingpage')->name('vCast')->middleware(VoteCastingBefore::class);
        Route::post('/Vote Casted', 'doneVote')->name('doneVote');
        Route::get('/Vote Failed', 'failVote')->name('failVote');
        Route::post('/Api Voter Submit', 'apiSubmit')->name('apiS')->middleware(LoginVoter::class);
        Route::post('/Api Verify OTP', 'vOTP')->name('vOTP');
    });
});


// Default Page for Handling 404 Errors
Route::fallback(function(){
    return redirect()->route('home');
});





