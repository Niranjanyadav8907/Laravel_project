<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserQuizAttempt;
use App\Models\Question;
use App\Models\UserAnswer;
use App\Models\Role;
use App\Models\Quiz;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;    
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller{
	
	public function all(){
		$check_access = Gate::allows('check-access', ['User', 'View']);
		
		if ($check_access) {
			return view('modules.users.all');
		} else {
			abort(403, 'Unauthorized');
		}
	}
	
	public function add(){
		$check_access = Gate::allows('check-access', ['User', 'Add']);
		
		if ($check_access) {
			return view('modules.users.add');
		} else {
			abort(403, 'Unauthorized');
		}
	}
	
	
	
	
	public function edit($id){
		$check_access = Gate::allows('check-access', ['User', 'Update']);
		
		if ($check_access) {
			$user = User::findOrFail($id);
			return view('modules.users.edit', compact('user'));
		} else {
			abort(403, 'Unauthorized');
		}
    }
	
	public function delete(Request $request){
		$check_access = Gate::allows('check-access', ['User', 'Delete']);
		
		if ($check_access) {
			$user = User::find($request->id);

			if (!$user) {
				return response()->json([
					'status' => false,
					'message' => 'User not found'
				], 404);
			}
			$user->delete();

			return response()->json([
				'status' => true,
				'message' => 'User delete successfully'
			]);
		} else {
			abort(403, 'Unauthorized');
		}
    }
	
	public function startAtamptQuizByUser(Request $request){
		
		$quiz = new UserQuizAttempt();
		$quiz->user_id =  auth()->id();
		$quiz->quiz_id =  $request->quiz_id;
		$quiz->score =  0;
		$quiz->started_at =  now();
		$quiz->finished_at =  now();
		$quiz->status =  'pending';
		$quiz->message =  'quiz started';
		$quiz_save = $quiz->save();
		
		if($quiz_save){
			return response()->json([
				'status'  => 'success',
				'message' => 'Quiz successfully saved 🎉',
				'quiz'   => $quiz_save
			]);
		}
		
		return response()->json([
			'status'  => 'error',
			'message' => 'Quiz saved failed'
		], 401);
	}

	public function submitQuizByUser(Request $request){
		$userId = auth()->id();

		if (!$userId) {
			return response()->json([
				'status'  => 'error',
				'message' => 'Unauthorized user'
			], 401);
		}

		$quizId  = $request->id;
		$answers = $request->parsedValue;
		
		$attempt = UserQuizAttempt::where('quiz_id', $quizId)->where('user_id', $userId)->first();

		if ($attempt) {
			$attempt->finished_at = now();
			$attempt->score       = 0;
			$attempt->status      = 'completed';
			$attempt->message      = $request->message;
			$attempt->save();
		}else{
			$attempt = UserQuizAttempt::create([
				'user_id'     => $userId,
				'quiz_id'     => $quizId,
				'finished_at' => now(),
				'score'       => 0,
				'message'       => $request->message,
				'status'       => 'completed'
			]);
		}
		
		if (!$quizId || empty($answers)) {
			
			UserAnswer::create([
				'attempt_id'      => $attempt->id,
				'question_id'     => 0,
				'selected_option' => 0,
				'is_correct'      => 0,
				'answered_at'     => now()
			]);
			
			return response()->json([
				'status'  => 'success',
				'message' => 'Quiz successfully submitted 🎉',
				'score'   => ''
			]);
			
		}

		$score = 0;
		$addedQuestions = [];

		foreach ($answers as $answer) {

			if (!isset($answer['question_id'], $answer['selected_option'])) {
				continue;
			}

			$questionId = $answer['question_id'];

			if (in_array($questionId, $addedQuestions)) {
				continue;
			}
			$addedQuestions[] = $questionId;

			$question = Question::find($questionId);
			
			if (!$question) continue;

			$isCorrect = ($answer['selected_option'] == $question->correct_option_number) ? 1 : 0;

			if ($isCorrect) {
				$score += (int) $question->marks;
			}

			UserAnswer::create([
				'attempt_id'      => $attempt->id,
				'question_id'     => $questionId,
				'selected_option' => $answer['selected_option'],
				'is_correct'      => $isCorrect,
				'answered_at'     => now()
			]);
		}
		
		$total_attempt_question = UserAnswer::where('attempt_id', $attempt->id)->count();
		$total_questions = Question::where('quiz_id', $attempt->quiz_id)->count();

		$attempt->update([
			'score'       => $score,
			'total_attempt_question'       => $total_attempt_question,
			'total_questions'       => $total_questions,
			'finished_at'=> now()
		]); 

		return response()->json([
			'status'  => 'success',
			'message' => 'Quiz successfully submitted 🎉',
			'score'   => $score
		]);
    }
    
	public function atamptQuizByUser(Request $request){
		echo'<pre>';
		print_r($_POST);
    }
	 
	public function startQuiz($id){ 
		return view('modules.quiz.quiz_start', ['id' => $id]);
    }

	//============================== profile =========================================
		
	public function profile()
	{
		return view('modules.users.profile');
	}
	 
	public function userProfile()
	{
		return view('modules.users.user_profile');
	}
 
	public function updateProfile(Request $request)
	{
		$user = auth()->user();
	 
		$validator = Validator::make($request->all(), [
			'name'              => 'required|string|max:255',
			'phone_number'      => 'nullable|string|max:20',
			'age'               => 'nullable|integer|min:1|max:120',
			'highest_education' => 'nullable|string|in:matric,intermediate,diploma,btech,bachelors,masters,mtech,phd,other',
			'work_experience'   => 'nullable|string|in:fresher,3_months,6_months,1_year,2_years,2_years_plus',
			'about'             => 'nullable|string|max:1000',
			'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'resume'            => 'nullable|file|mimes:pdf,doc,docx|max:5120',
			'certificate'       => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
			'old_password'      => 'nullable|string',
			'new_password'      => 'nullable|string|min:8|confirmed',
		]);
	 
		if ($validator->fails()) {
			return response()->json([
				'status'  => false,
				'message' => 'Validation Error',
				'errors'  => $validator->errors()
			], 422);
		}
	 
		try {
			$user->name              = $request->name;
			$user->phone_number      = $request->phone_number;
			$user->age               = $request->age;
			$user->highest_education = $request->highest_education;
			$user->work_experience   = $request->work_experience;
			$user->about             = $request->about;
	 
			// ---- Password change ----
			if ($request->filled('old_password') && $request->filled('new_password')) {
				if (!Hash::check($request->old_password, $user->password)) {
					return response()->json([
						'status'  => false,
						'message' => 'Validation Error',
						'errors'  => ['old_password' => ['Old password is incorrect.']]
					], 422);
				}
				$user->password = Hash::make($request->new_password);
			}
	 
			// ---- Profile image upload ----
			if ($request->hasFile('image')) {
				if (!empty($user->image)) {
					$oldPath = public_path('assets/images/profile_images/' . $user->image);
					if (file_exists($oldPath)) unlink($oldPath);
				}
				$image     = $request->file('image');
				$imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
				$image->move(public_path('assets/images/profile_images'), $imageName);
				$user->image = $imageName;
			}
	 
			// ---- Resume upload ----
			if ($request->hasFile('resume')) {
				if (!empty($user->resume)) {
					$oldPath = public_path('assets/documents/resume/' . $user->resume);
					if (file_exists($oldPath)) unlink($oldPath);
				}
				$resume     = $request->file('resume');
				$resumeName = time() . '_' . uniqid() . '.' . $resume->getClientOriginalExtension();
				$resume->move(public_path('assets/documents/resume'), $resumeName);
				$user->resume = $resumeName;
			}
	 
			// ---- Certificate upload ----
			if ($request->hasFile('certificate')) {
				if (!empty($user->certificate)) {
					$oldPath = public_path('assets/documents/certificate/' . $user->certificate);
					if (file_exists($oldPath)) unlink($oldPath);
				}
				$certificate     = $request->file('certificate');
				$certificateName = time() . '_' . uniqid() . '.' . $certificate->getClientOriginalExtension();
				$certificate->move(public_path('assets/documents/certificate'), $certificateName);
				$user->certificate = $certificateName;
			}
	 
			$user->save();
	 
			$eduMap = [
				'matric'       => 'Matric (10th)',
				'intermediate' => 'Intermediate (12th)',
				'diploma'      => 'Diploma / Certificate',
				'btech'        => 'B.Tech / B.E.',
				'bachelors'    => "Bachelor's Degree (BCA/BA/BSc/BCom)",
				'masters'      => "Master's Degree (MCA/MA/MSc/MCom)",
				'mtech'        => 'M.Tech / M.E.',
				'phd'          => 'PhD / Doctorate',
				'other'        => 'Other',
			];
			$workMap = [
				'fresher'      => 'Fresher',
				'3_months'     => '3 Months',
				'6_months'     => '6 Months',
				'1_year'       => '1 Year',
				'2_years'      => '2 Years',
				'2_years_plus' => '2 Years +',
			];
	 
			return response()->json([
				'status'  => true,
				'message' => 'Profile updated successfully!',
				'data'    => [
					'name'                    => $user->name,
					'image'                   => $user->image,
					'highest_education'       => $user->highest_education,
					'highest_education_label' => $eduMap[$user->highest_education] ?? '',
					'work_experience'         => $user->work_experience,
					'work_experience_label'   => $workMap[$user->work_experience] ?? '',
					'resume'                  => $user->resume,
					'certificate'             => $user->certificate,
				]
			], 200);
	 
		} catch (\Exception $e) {
			return response()->json([
				'status'  => false,
				'message' => 'Failed to update profile: ' . $e->getMessage()
			], 500);
		}
	}
 
// ======================== Remove Profile Image ========================
	public function removeProfileImage()
	{
		$user = auth()->user();
		try {
			if ($user->image) {
				$imagePath = public_path('assets/images/profile_images/' . $user->image);
				if (file_exists($imagePath)) unlink($imagePath);
				$user->image = null;
				$user->save();
				return response()->json(['status' => true, 'message' => 'Profile image removed successfully!'], 200);
			}
			return response()->json(['status' => false, 'message' => 'No profile image to remove.'], 400);
		} catch (\Exception $e) {
			return response()->json(['status' => false, 'message' => 'Failed to remove profile image: ' . $e->getMessage()], 500);
		}
	}
 
// ======================== Remove Resume / Certificate ========================
	public function removeDocument(Request $request)
	{
		$user = auth()->user();
		$type = $request->input('type'); 
	 
		if (!in_array($type, ['resume', 'certificate'])) {
			return response()->json(['status' => false, 'message' => 'Invalid document type.'], 400);
		}
	 
		$folder = $type === 'resume' ? 'assets/documents/resume/' : 'assets/documents/certificate/';
	 
		try {
			if ($user->$type) {
				$filePath = public_path($folder . $user->$type);
				if (file_exists($filePath)) unlink($filePath);
				$user->$type = null;
				$user->save();
				return response()->json([
					'status'  => true,
					'message' => ucfirst($type) . ' removed successfully!'
				], 200);
			}
			return response()->json(['status' => false, 'message' => 'No ' . $type . ' to remove.'], 400);
		} catch (\Exception $e) {
			return response()->json(['status' => false, 'message' => 'Failed to remove ' . $type . ': ' . $e->getMessage()], 500);
		}
	}


// ======================== User Dashboard ========================

	public function userDashboard()
	{
		return view('user.dashboard');
	}

	public function userDashboardData()
	{
		$userId = auth()->id();

		$totalAttempts = UserQuizAttempt::where('user_id', $userId)->count();

		$averageScore = UserQuizAttempt::where('user_id', $userId)->avg('score');

		$highestScore = UserQuizAttempt::where('user_id', $userId)->max('score');

		$totalPoints = UserQuizAttempt::where('user_id', $userId)->sum('score');

		return response()->json([
			'status'        => true,
			'total_attempts' => $totalAttempts ?? 0,
			'average_score'  => round($averageScore ?? 0, 2),
			'highest_score'  => $highestScore ?? 0,
			'total_points'   => $totalPoints ?? 0,
		]);
	}
//========================================== User Quiz History Page=====================================================
	public function quizHistory()
	{
		return view('modules.users.quiz_history');
	}

	public function quizHistoryData()
	{
		$userId = auth()->id();

		$attempts = DB::table('user_quiz_attempts as qa')
			->leftJoin('quiz', 'quiz.id', '=', 'qa.quiz_id')
			->where('qa.user_id', $userId)
			->select(
				'qa.id',
				'qa.quiz_id',
				'qa.score',
				'qa.total_attempt_question',
				'qa.total_questions',
				'qa.started_at',
				'qa.finished_at',
				'qa.status',
				'qa.message',
				'quiz.quiz_title as quiz_name'
			)
			->orderBy('qa.id', 'desc')
			->get()
			->map(function ($item) {
				return [
					'id'                     => $item->id,
					'quiz_id'                => $item->quiz_id,
					'quiz_name'              => $item->quiz_name ?? 'N/A',
					'score'                  => $item->score ?? 0,
					'total_attempt_question' => $item->total_attempt_question ?? 0,
					'total_questions'        => $item->total_questions ?? 0,
					'started_at'             => $item->started_at
												? \Carbon\Carbon::parse($item->started_at)->format('d M Y, h:i A')
												: '-',
					'finished_at'            => $item->finished_at
												? \Carbon\Carbon::parse($item->finished_at)->format('d M Y, h:i A')
												: '-',
					'status'                 => $item->status ?? '-',
					'message'                => $item->message ?? '-',
				];
			});

		return response()->json([
			'status' => true,
			'data'   => $attempts,
		]);
	}

	public function quizHistoryDetail($attemptId)
	{
		$userId = auth()->id();

		$attempt = DB::table('user_quiz_attempts as qa')
			->leftJoin('quiz', 'quiz.id', '=', 'qa.quiz_id')
			->where('qa.id', $attemptId)
			->where('qa.user_id', $userId)
			->select(
				'qa.id',
				'qa.quiz_id',
				'qa.score',
				'quiz.quiz_title as quiz_name'
			)
			->first();

		if (!$attempt) {
			return response()->json([
				'status'  => false,
				'message' => 'Attempt not found'
			], 404);
		}

		$answers = UserAnswer::where('attempt_id', $attemptId)
			->with('question')
			->get()
			->map(function ($ans) {
				return [
					'question'        => $ans->question->question_text ?? 'N/A',
					'selected_option' => $ans->selected_option,
					'correct_option'  => $ans->question->correct_option_number ?? null,
					'is_correct'      => $ans->is_correct,
					'marks'           => $ans->question->marks ?? 0,
				];
			});

		$correct   = $answers->where('is_correct', 1)->count();
		$incorrect = $answers->where('is_correct', 0)->count();

		return response()->json([
			'status'    => true,
			'quiz_name' => $attempt->quiz_name ?? 'N/A',
			'score'     => $attempt->score,
			'correct'   => $correct,
			'incorrect' => $incorrect,
			'answers'   => $answers,
		]);
	}

//============================== User Result Page=========================
	public function myResult()
	{
		return view('modules.users.results');
	}

	public function myResultData()
	{
		$userId = auth()->id();

		$attempts = DB::table('user_quiz_attempts as qa')
			->leftJoin('quiz', 'quiz.id', '=', 'qa.quiz_id')
			->leftJoin('categories', 'categories.id', '=', 'quiz.category_id')
			->where('qa.user_id', $userId)
			->where('qa.status', 'completed')
			->select(
				'qa.id as attempt_id',
				'quiz.quiz_title',
				'categories.name as category',
				'qa.score',
				'qa.total_questions',
				'qa.started_at',
				'qa.finished_at'
			)
			->orderBy('qa.id', 'desc')
			->get()
			->map(function ($r) {
				$pct = $r->total_questions > 0
					   ? round(($r->score / $r->total_questions) * 100, 2) : 0;
				return [
					'attempt_id'      => $r->attempt_id,
					'quiz_title'      => $r->quiz_title ?? 'N/A',
					'category'        => $r->category   ?? 'General',
					'score'           => $r->score ?? 0,
					'total_questions' => $r->total_questions ?? 0,
					'started_at'      => $r->started_at
										 ? \Carbon\Carbon::parse($r->started_at)->format('d M Y, h:i A') : '-',
					'finished_at'     => $r->finished_at
										 ? \Carbon\Carbon::parse($r->finished_at)->format('d M Y, h:i A') : '-',
					'status'          => $pct >= 60 ? 'Qualified' : 'Not Qualified',
				];
			});

		return response()->json(['status' => true, 'data' => $attempts]);
	}
	public function myResultDetail($attemptId)
	{
		$userId = auth()->id();

		// Security
		$attempt = DB::table('user_quiz_attempts as qa')
			->leftJoin('quiz', 'quiz.id', '=', 'qa.quiz_id')
			->where('qa.id', $attemptId)
			->where('qa.user_id', $userId)  
			->select('qa.*', 'quiz.quiz_title')
			->first();

		if (!$attempt) {
			return response()->json(['status' => false, 'message' => 'Not found'], 404);
		}

		$user       = auth()->user();
		$userImage  = $user->image ? asset('assets/images/profile_images/' . $user->image) : null;

		$pct       = $attempt->total_questions > 0
					 ? round(($attempt->score / $attempt->total_questions) * 100, 2) : 0;
		$qualified = $pct >= 60;
		$level     = $pct >= 80 ? 'Advanced' : ($pct >= 60 ? 'Intermediate' : 'Beginner');

		return response()->json([
			'status'         => true,
			'user_name'      => $user->name ?? 'N/A',
			'user_email'     => $user->email ?? 'N/A',
			'user_image'     => $userImage,
			'quiz_title'     => $attempt->quiz_title ?? 'N/A',
			'total_obtained' => $attempt->score ?? 0,
			'total_possible' => $attempt->total_questions ?? 0,
			'percentage'     => $pct,
			'qualified'      => $qualified,
			'performance'    => $level,
			'attempts'       => [[
				'quiz_title' => $attempt->quiz_title ?? 'N/A',
				'category'   => 'General',
				'score'      => $attempt->score ?? 0,
				'total'      => $attempt->total_questions ?? 0,
				'date'       => $attempt->finished_at
								? \Carbon\Carbon::parse($attempt->finished_at)->format('d M Y') : '-',
			]],
		]);
	}
//==================================================

	public function userDetailProfile($id)
	{
		$user = \App\Models\User::find($id);
	 
		if (!$user) {
			return response()->json([
				'status'  => false,
				'message' => 'User not found',
			], 404);
		}
	 
		return response()->json([
			'status' => true,
			'data'   => [
				'id'                => $user->id,
				'name'              => $user->name,
				'email'             => $user->email,
				'phone_number'      => $user->phone_number      ?? null,
				'age'               => $user->age               ?? null,
				'highest_education' => $user->highest_education ?? null,
				'work_experience'   => $user->work_experience   ?? null,
				'about'             => $user->about             ?? null,
				'image'             => $user->image             ?? null,
				'resume'            => $user->resume            ?? null,   
				'certificate'       => $user->certificate       ?? null,   
				'status'            => $user->status            ?? 'active',
				'role'              => $user->role              ?? 'user',
				'created_at'        => $user->created_at,
				'last_login_at'     => $user->last_login_at     ?? null,
			],
		]);
	}
//==========================================user Edit Modal============================================
	public function getUsers()
	{
		$users = User::with('category')
			->orderBy('id', 'desc')
			->get()
			->map(function($user) {
				$arr = $user->toArray();
				$arr['category_name'] = $user->category ? $user->category->name : null;
				
				$arr['assigned_quizzes_count'] = $user->assigned_quizzes 
					? count(json_decode($user->assigned_quizzes, true)) 
					: 0;
				
				return $arr;
			});

		return response()->json($users);
	}

	public function getRolesList()
	{
		$roles = Role::where('status', 1)
					->select('id', 'role_name as name')
					->get();
		return response()->json($roles);
	}

	public function getCategoriesList()
	{
		$categories = Category::where('status', 'active')
			->select('id', 'name')
			->orderBy('name')
			->get();
		return response()->json($categories);
	}

	// ==================== USER DETAIL FOR EDIT MODAL ====================
	public function userDetail($id)
	{
		$user = User::find($id);
		if (!$user) {
			return response()->json(['status' => false, 'message' => 'User not found']);
		}

		$roles = Role::where('status', 1)
					->select('id', 'role_name as name')
					->get();

		$categoryName = null;
		if ($user->category_id) {
			$cat = Category::find($user->category_id);
			$categoryName = $cat ? $cat->name : null;
		}

		// Fetch All Active Quizzes
		$quizzes = DB::table('quiz')
			->where('status', 'Active')
			->select('id', 'quiz_title', 'difficulty')
			->orderBy('quiz_title')
			->get()
			->map(fn($q) => [
				'id'          => $q->id,
				'quiz_title'  => $q->quiz_title,
				'difficulty'  => $q->difficulty ?? 'Medium',
			])
			->toArray();

		// Assigned Quizzes from JSON column
		$assignedIds = [];
		if ($user->assigned_quizzes) {
			$assignedIds = json_decode($user->assigned_quizzes, true) ?? [];
		}

		return response()->json([
			'status'            => true,
			'user'              => array_merge($user->toArray(), ['category_name' => $categoryName]),
			'roles'             => $roles,
			'quizzes'           => $quizzes,
			'assigned_quiz_ids' => $assignedIds,
		]);
	}

	// ==================== ADD NEW USER ====================
	public function addManually(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'name'        => 'required|string|max:255',
			'email'       => 'required|email|unique:users,email',
			'role'        => 'required|exists:role,id',          
			'password'    => 'required|min:6',
			'category_id' => 'nullable|exists:categories,id',
			'status'      => 'nullable|in:active,inactive',
		]);

		if ($validator->fails()) {
			return response()->json([
				'status'  => false,
				'errors'  => $validator->errors(),
				'message' => 'Validation failed'
			], 422);
		}

		$user = User::create([
			'name'             => $request->name,
			'email'            => $request->email,
			'role'             => $request->role,                    
			'password'         => Hash::make($request->password),
			'category_id'      => $request->category_id ?: null,
			'status'           => $request->status ?? 'active',
			'assigned_quizzes' => null,
		]);

		return response()->json([
			'status'  => true, 
			'message' => 'User added successfully!', 
			'user'    => $user
		]);
	}

	// ==================== UPDATE ROLE + QUIZZES ====================
	public function updateRoleAndQuizzes(Request $request)
	{
		$user = User::find($request->user_id);
		if (!$user) {
			return response()->json(['status' => false, 'message' => 'User not found']);
		}

		$user->role = $request->role;

		$quizIds = $request->quiz_ids ?? [];
		$user->assigned_quizzes = !empty($quizIds) 
			? json_encode(array_map('intval', $quizIds)) 
			: null;

		$user->save();

		return response()->json([
			'status'  => true, 
			'message' => 'User role and quizzes updated successfully!'
		]);
	}
	public function userAchievements()
	{
		return view('modules.users.achievements');
	}
}
