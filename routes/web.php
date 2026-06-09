<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

//=======================
// backend routes
//=========================

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

//Route::view('dashboard','backend.pages.dashboard')->name('dashboard');


//========== Chapter Routes ===============
Route::get('chapter/chapter-data/{id}','Backend\ChapterController@show')->middleware('auth');
Route::get('chapter/get-chapter-member-data/{id}','Backend\ChapterController@showChapterMember')->middleware('auth');
Route::prefix('chapter')->namespace('Backend')->middleware('auth')->group(function () {
    Route::get('all','ChapterController@index')->name('chapters');
    Route::get('remove/{id}','ChapterController@delete')->name('chapter.remove');
    Route::post('added','ChapterController@store')->name('chapter.store');
    Route::post('update','ChapterController@update')->name('chapter.update');
    Route::get('members','ChapterController@members')->name('member.chapters');
    Route::post('add-member','ChapterController@addMember')->name('store.chapter.member');
    Route::get('remove-member/{id}','ChapterController@removeMember')->name('remove.member.chapter');
    Route::post('update-member','ChapterController@updateMember')->name('update.chapter.member');
});

//========== Library:magazine Routes ===============
Route::prefix('library/magazine')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','MagazineController@allMagazines')->name('library.magazine');
    Route::get('view/{slug}','MagazineController@viewMagazine');
    Route::get('edit/{slug}','MagazineController@editMagazine');
    Route::post('update/{slug}','MagazineController@updateMagazine');
    Route::get('remove/{slug}','MagazineController@removeMagazine');
    Route::get('add','MagazineController@addMagazine')->name('add.magazine');
    Route::post('added','MagazineController@storeMagazine')->name('magazine.added');
    Route::get('translate/{slug}','MagazineController@translate');
    Route::post('translate/{slug}','MagazineController@translated')->name('update.bn.magazine');
});
Route::get('magazines-data','Backend\Library\MagazineController@magazinesJSON');


//========== Library:megazine:articles Routes ===============
Route::prefix('library/magazine/article')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','ArticleController@allArticles')->name('magazine.article');
    Route::get('view/{slug}','ArticleController@viewArticle');
    Route::get('edit/{slug}','ArticleController@editArticle');
    Route::post('update/{slug}','ArticleController@updateArticle');
    Route::get('remove/{slug}','ArticleController@removeArticle');
    Route::get('add','ArticleController@addArticle')->name('add.article');
    Route::post('article','ArticleController@storePaper')->name('article.added');
    Route::get('translate/{slug}','ArticleController@translateArtlce')->name('article.translate');
    Route::post('translate/{slug}/update','ArticleController@translateArtlceUpdate')->name('update.bn.article');
});


//========== Library:research papers Routes ===============
Route::prefix('library/paper')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','ResearchPaperController@allPapers')->name('library.paper');
    Route::get('view/{slug}','ResearchPaperController@viewPaper');
    Route::get('edit/{slug}','ResearchPaperController@editPaper');
    Route::post('update/{slug}','ResearchPaperController@updatePaper');
    Route::get('remove/{slug}','ResearchPaperController@removePaper');
    Route::get('add','ResearchPaperController@addPaper')->name('add.paper');
    Route::post('paper','ResearchPaperController@storePaper')->name('paper.added');
});

//========== Library:news Routes ===============
Route::prefix('library/news')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','NewsController@allNews')->name('library.news');
    Route::get('view/{slug}','NewsController@viewNews');
    Route::get('edit/{slug}','NewsController@editNews');
    Route::post('update/{slug}','NewsController@updateNews');
    Route::get('remove/{slug}','NewsController@removeNews');
    Route::get('add','NewsController@addNews')->name('add.news');
    Route::post('added','NewsController@storeNews')->name('news.added');
});


//========== Library:course Routes ===============
Route::prefix('library/course')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','CourseController@allCourses')->name('library.courses');
    Route::get('view/{slug}','CourseController@viewCourse');
    Route::get('edit/{slug}','CourseController@editCourse');
    Route::post('update/{slug}','CourseController@updateCourse');
    Route::get('remove/{slug}','CourseController@removeCourse');
    Route::get('add','CourseController@addCourse')->name('add.course');
    Route::post('added','CourseController@storeCourse')->name('course.added');
});

//========== Library:class Routes ===============
Route::prefix('library/course/class')->namespace('Backend\Library')->middleware('auth')->group(function () {
    Route::get('all','ClassController@allClasses')->name('course.classes');
//    Route::get('view/{slug}','ClassController@viewClass');
    Route::get('edit/{slug}','ClassController@editClass');
    Route::post('update/{slug}','ClassController@updateClass');
    Route::get('remove/{slug}','ClassController@removeClass');
    Route::get('add','ClassController@addClass')->name('add.class');
    Route::post('added','ClassController@storeClass')->name('class.added');
});


//========== Events Routes ===============
Route::prefix('event')->namespace('Backend\Event')->middleware('auth')->group(function () {
    Route::get('all','EventController@allEvents')->name('events');
    Route::get('view/{slug}','EventController@viewEvent');
    Route::get('edit/{slug}','EventController@editEvent');
    Route::post('update/{slug}','EventController@updateEvent');
    Route::get('remove/{slug}','EventController@removeEvent');
    Route::get('add','EventController@addEvent')->name('add.event');
    Route::post('added','EventController@storeEvent')->name('event.added');
    Route::get('{slug}/register-members','EventController@registers')->name('event.registers');
    Route::get('member/{id}/remove','EventController@removeMember')->name('member.remove');
    Route::post('bulk-mail','EventController@bulkMail')->name('event.mail');

});


//========== Fact:content Routes ===============
Route::prefix('fact/content')->namespace('Backend\Fact')->middleware('auth')->group(function () {
    Route::get('all','ContentFactController@allContents')->name('content.facts');
    Route::get('view/{slug}','ContentFactController@viewContent');
    Route::get('edit/{slug}','ContentFactController@editContent');
    Route::post('update/{slug}','ContentFactController@updateContent');
    Route::get('remove/{slug}','ContentFactController@removeContent');
    Route::get('add','ContentFactController@addContent')->name('add.content');
    Route::post('added','ContentFactController@storeContent')->name('content.added');
});

//========== Fact:video Routes ===============
Route::prefix('fact/video')->namespace('Backend\Fact')->middleware('auth')->group(function () {
    Route::get('all','VideoFactController@allVideos')->name('video.facts');
    Route::get('view/{slug}','VideoFactController@viewVideo');
    Route::get('edit/{slug}','VideoFactController@editVideo');
    Route::post('update/{slug}','VideoFactController@updateVideo');
    Route::get('remove/{slug}','VideoFactController@removeVideo');
    Route::get('add','VideoFactController@addVideo')->name('add.video');
    Route::post('added','VideoFactController@storeVideo')->name('video.added');
});


//========== Fact:Poster Routes ===============
Route::prefix('fact/poster')->namespace('Backend\Fact')->middleware('auth')->group(function () {
    Route::get('all','PosterFactController@allPosters')->name('fact.poster');
    Route::get('edit/{slug}','PosterFactController@editPoster')->name('poster.edit');
    Route::post('update/{slug}','PosterFactController@updatePoster')->name('update.poster');
    Route::get('remove/{slug}','PosterFactController@removePoster')->name('poster.remove');
    Route::post('added','PosterFactController@storePoster')->name('poster.added');
    Route::get('add/image/{slug}','PosterFactController@addImage')->name('poster.add_image');
    Route::post('add/image','PosterFactController@storeImage')->name('poster.store_image');
    Route::get('remove/image/{id}','PosterFactController@removeImage')->name('remove.image');
});

//========== Fact:Blog Routes ===============
Route::prefix('fact/blog')->namespace('Backend\Fact')->middleware('auth')->group(function () {
    Route::get('all','BlogFactController@allBlogs')->name('fact.blog');
    // Route::get('view/{slug}','BlogFactController@viewVideo');
    Route::get('edit/{slug}','BlogFactController@edit')->name('blog.edit');
    Route::post('update/{slug}','BlogFactController@update')->name('blog.update');
    Route::get('remove/{slug}','BlogFactController@delete')->name('blog.remove');
    Route::get('add','BlogFactController@create')->name('create.blog');
    Route::post('store','BlogFactController@store')->name('store.blog');
});

//========== Octophin User Management Routes ===============
Route::prefix('wwd')->namespace('Backend')->middleware('auth')->group(function () {
    Route::get('all','WhatWeDoController@index')->name('we.dos');
    Route::post('wwe-create','WhatWeDoController@store')->name('wedo.store');
    Route::get('edit/{id}','WhatWeDoController@edit');
    Route::post('update/{id}','WhatWeDoController@update');
    Route::get('remove/{id}','WhatWeDoController@remove');
});


//========== Social Media Images Routes ===============
Route::prefix('media')->namespace('Backend\Media')->middleware('auth')->group(function () {
    Route::get('all','GalleryController@gallery')->name('gallery');
    Route::get('remove/{id}','GalleryController@removeGallery')->name('remove.social.media');
    Route::get('add','GalleryController@addMedia')->name('add.image');
    Route::post('added','GalleryController@storeMedia')->name('image.store');
});


//========== Octophin Body Routes ===============
Route::prefix('octophin/body')->namespace('Backend')->middleware('auth')->group(function () {
    Route::get('all','OctophinBodyController@allBodyCategories')->name('body.categories');
    Route::post('added','OctophinBodyController@storeBodyCategory')->name('body.store');
    Route::post('body/update/{id}','OctophinBodyController@updateBody')->name('body.update');
    Route::get('members','OctophinBodyController@bodyMembers')->name('body.members');
    Route::post('member','OctophinBodyController@bodyMemberStore')->name('store.member');
    Route::get('member-edit/{id}','OctophinBodyController@bodyMemberEdit')->name('edit.body_member');
    Route::post('member-update','OctophinBodyController@bodyMemberUpdate')->name('update.body_member');
    Route::get('member-remove/{id}','OctophinBodyController@bodyMemberRemove')->name('remove.body_member');
    Route::get('translate/{id}','OctophinBodyController@translate')->name('locale.body_member');
    Route::post('translate/{id}','OctophinBodyController@translateUpdate')->name('update.bn.body_member');
});


//========== Octophin User Management Routes ===============
Route::prefix('user')->namespace('Backend')->middleware('auth')->group(function () {
    Route::get('all','UserController@all')->name('all.users');
    Route::get('request','UserController@requested')->name('new.users');
    Route::get('view/details/{id}','UserController@details')->name('view.user_details');
    Route::get('change/role/{id}','UserController@changeRole')->name('change.role');
    Route::put('change/role/{id}','UserController@updateRole')->name('update.role');
    Route::get('approve-user/{id}','UserController@userApproved')->name('approve.user');
    Route::get('remove-user/{id}','UserController@userRemoved')->name('remove.user');
});



//========== Membership Routes ===============
Route::prefix('membership')->namespace('Backend')->middleware('auth')->group(function () {
    Route::get('pricings','MembershipController@pricings')->name('membership.pricing');
    Route::post('pricings','MembershipController@storePricing')->name('store.pricing');
    Route::get('membership-plan-data/{id}','MembershipController@getPlanData');
    Route::post('membership-plan-update','MembershipController@updatePlan')->name('update.membership');
    Route::get('membership-plan-delete/{id}','MembershipController@deletePlan')->name('delete.membership.plan');
});



//========== Exam Routes ===============
Route::prefix('exam')->namespace('Backend\Exam')->middleware('auth')->group(function () {
    Route::get('all','ExamController@allExams')->name('exams');
    Route::get('view/{slug}','ExamController@viewExam');
    Route::get('edit/{slug}','ExamController@editExam');
    Route::post('update/{slug}','ExamController@updateExam');
    Route::get('remove/{slug}','ExamController@removeExam');
    Route::get('add','ExamController@addExam')->name('create.exam');
    Route::any('added','ExamController@storeExam')->name('exam.added');
    Route::get('questions/add/{slug}','ExamController@addQuestions');
    Route::get('questions/view/{slug}','ExamController@viewQuestions');
    Route::get('questions/edit/{id}','ExamController@editQuestion');
    Route::post('question/update/{id}','ExamController@updateQuestion');
    Route::post('questions/added','ExamController@storeQuestions')->name('store.questions');
    Route::get('show/result','ExamController@showResultPage')->name('exam.result');
    Route::get('result/{slug}','ExamController@showStudentResultList');
});
Route::get('manage-certificate','CertificateGeneratorController@index')->name('manage.certificate')->middleware('auth');
Route::post('manage-certificate','CertificateGeneratorController@store')->name('store.certificate-data')->middleware('auth');

//========== Exam Frontend Page Routes ===============
Route::namespace('Frontend\Exam')->middleware('auth')->group(function () {
    Route::view('start/exam/now','frontend.exam.exam_start_page');
    Route::get('octophin/examination','StudentExamController@showExamPage')->name('exam.student');
    Route::post('student/answer/script','StudentExamController@answerScript');
    Route::post('disqualified/from/exam','StudentExamController@disqualifiedFromExam');
// http://127.0.0.1:8000/octophin/disqualified-from-exam
    Route::view('answer','frontend.exam.answer');

});

Route::post('start/exam/exam-history-insert','Frontend\Exam\StudentExamController@InsertStudentHistory')->middleware('auth');


Route::get('mass-email','MassEmailController@mailBox')->name('mass.email');
Route::post('mass-email-sent','MassEmailController@sentEmail')->name('sent.message');

//=======================
// Frontend routes
//=========================

//localization
Route::get('locale/{local}',function($local){
    Session::put('locale',$local);
    return back();
});


Route::namespace('Frontend')->group(function () {
    //index page
    Route::get('/','PageController@index')->name('front.index');
    
    //events
    Route::get('all/events','PageController@showAllEvents')->name('all.events');
    Route::get('event/{slug}','PageController@showSingleEvents')->name('show.event');
    Route::get('event/{slug}/register','PageController@registerEventForm')->name('event.registration');
    Route::post('event/{slug}/register','PageController@registerEvent')->name('store.event.register');

    //magazine pages
    Route::get('magazines','PageController@magazines')->name('front.magazine');
    Route::get('magazine/{slug}','PageController@magazine');
    Route::get('article/{slug}','PageController@article');
    Route::get('article/download/{slug}','PageController@articleDownload');

    //octophin body
    Route::get('octophin/body/{slug}','PageController@octophinBody')->name('front.body');

    //octophin chapters
    Route::get('chapter/{slug}','PageController@chapterDetails')->name('front.chapter');

    //content page
    Route::get('contents','PageController@contents')->name('front.content');
    Route::get('content/{slug}','PageController@viewContent')->name('content.view');
    //video page
    Route::get('videos','PageController@videos')->name('front.video');
    //poster page
    Route::get('posters','PageController@posters')->name('front.posters');
    Route::get('poster/{slug}/gallery','PageController@posterGallery')->name('poster.gallery');

    //poster page
    Route::get('blogs','PageController@blogs')->name('front.blogs');
    Route::get('blog/{slug}','PageController@singleBlog')->name('single.blog');
    //news pages
    Route::get('news','PageController@news')->name('front.news');
    Route::get('news/{slug}','PageController@newsDetails');

    //courses pages
    Route::get('courses','PageController@courses')->name('front.courses');
    Route::get('course/{slug}','PageController@courseDetails');
    Route::get('course/{slug}/registration','PageController@courseRegistration')->name('course.registration');

    //registration route
    Route::get('membership','PageController@membership')->name('front.membership');

    //users profile
    Route::prefix('user')->middleware('auth')->group(function(){
        Route::get('profile','PageController@profile')->name('user.profile');
        Route::post('profile','PageController@userDataInsert')->name('profile.data_insert');
        Route::post('profile-update','PageController@userDataUpdate')->name('profile.update');
    });
});

// ======================================== //
// Route::view('student/registration','frontend.exam.registration');
Route::post('student/registration/store','Backend\StudentController@studentInfoStore')->name('new_student.course.enrolled');
Route::get('student/course/{slug}/enroll','Backend\Library\CourseController@courseEnrolled')->name('login.course.enroll')->middleware('auth');
Route::get('student/courses','Backend\Library\CourseController@studentCourses')->name('student.courses')->middleware('auth');
Route::get('student/course/{slug}/classes','Backend\Library\CourseController@courseContent')->name('student.course.classes')->middleware('auth');
Route::get('certificate/{id}','CertificateGeneratorController@studentCertificate');

// Route::view('sample','frontend.certificate_generate');

Route::get('sample',function(){
    return Hash::make('password');
});