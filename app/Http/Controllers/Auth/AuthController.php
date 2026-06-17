<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Mail\WelcomeMail;                    
use Illuminate\Support\Facades\Mail; 
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 

class AuthController extends Controller
{
    
	public function welcome(){
		return view('home');
	}
	
	public function showLogin(){
		$user = auth()->user();
		
		if (!$user) {
			return view('auth.login');
		}
		
		$logged_user = User::find($user->id);
		
		if($logged_user->role == 1 || $logged_user->role == 2 || $logged_user->role == 4){
			return redirect()->route('admin.dashboard');
		}else if($logged_user->role == 3){
			return redirect()->route('user.dashboard');
		}else{
			return redirect()->route('welcome')->with('success', 'User Access Granted!');
		}
	}
	
	public function showRegistration(){
		$categories = Category::where('status', 'active')->get();
		return view('auth.register', compact('categories'));
	}
	
		public function showForgotPassword(){
			if(auth()->check()){
				return redirect()->route('showLogin');
			}
			return view('auth.forgot-password');
		}
	
		public function ajaxForgotPassword(Request $request){
		$validator = Validator::make($request->all(), [
			'email' => 'required|email|exists:users,email',
		],[
			'email.exists' => 'No account found with this email address.',
		]);

		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'errors' => $validator->errors()
			], 422);
		}

		$token = Str::random(64);

		DB::table('password_reset_tokens')->updateOrInsert(
			['email' => $request->email],
			[
				'email'      => $request->email,
				'token'      => Hash::make($token),
				'created_at' => Carbon::now(),
			]
		);

		$resetLink = route('password.reset', [
			'token' => $token,
			'email' => $request->email
		]);

		$user = User::where('email', $request->email)->first();

		Mail::send('emails.reset-password',
			[
				'resetLink' => $resetLink,
				'name'      => $user->name,
			],
			function($message) use ($request) {
				$message->to($request->email)
						->subject('Reset Your Password - Quiz Application');
			}
		);

		return response()->json([
			'status'  => true,
			'message' => 'Password reset link sent to your email.',
		]);
	}
	
	public function ajaxRegister(Request $request){
		if($request->id != ''){ 
			$validator = \Validator::make(
				$request->all(),
				[
					'name' => 'required|string|max:255',
				]
			);
			
			if ($validator->fails()) {
				return response()->json([
					'status' => false,
					'errors' => $validator->errors()
				], 422);
			}
			
			$user = User::findOrFail($request->id);
			$user->name = $request->name;
			$user->save();
			
			return response()->json([
				'status'  => true,
				'message' => 'User update successfully'
			]);

		} else {

			$validator = \Validator::make(
				$request->all(),
				[
					'name'              => 'required|string|max:255',
					'email'             => 'required|email|unique:users,email',
					'password'          => 'required|min:6',
					'category_id'       => 'required|exists:categories,id',
					'phone_number'      => 'required|digits_between:7,15',
					'age'               => 'required|integer|min:10|max:100',
					'highest_education' => 'required|string|in:matric,intermediate,diploma,btech,bachelors,masters,mtech,phd,other',
					'work_experience'   => 'required|string|in:fresher,3_months,6_months,1_year,2_years,2_years_plus',
				],
				[
					'email.unique'                  => 'This email is already registered. Please login.',
					'phone_number.required'         => 'Phone number is required.',
					'phone_number.digits_between'   => 'Phone number must be 7 to 15 digits.',
					'age.required'                  => 'Age is required.',
					'age.integer'                   => 'Age must be a valid number.',
					'age.min'                       => 'Age must be at least 10.',
					'age.max'                       => 'Age cannot be more than 100.',
					'highest_education.required'    => 'Please select your highest education.',
					'highest_education.in'          => 'Selected education is not valid.',
					'work_experience.required'      => 'Please select your work experience.',
					'work_experience.in'            => 'Selected work experience is not valid.',
				]
			);

			if ($validator->fails()) {
				return response()->json([
					'status' => false,
					'errors' => $validator->errors()
				], 422);
			}
			
			$status = 'inactive';
			if($request->is_inactive){
				$status = 'active';
			}

			$user = User::create([
				'name'                 => $request->name,
				'email'                => $request->email,
				'password'             => Hash::make($request->password),
				'agree_term_condition' => $request->is_inactive,
				'status'               => $status,
				'role'                 => 3,
				'category_id'          => $request->category_id,
				'phone_number'         => $request->phone_number,
				'age'                  => $request->age,
				'highest_education'    => $request->highest_education,
				'work_experience'      => $request->work_experience,
			]);

			Auth::login($user);
			$logged_user = User::find($user->id);
			
			if($logged_user->role == 1 || $logged_user->role == 2 || $logged_user->role == 4){
				$redirectUrl = route('admin.dashboard');
			} else {
				$redirectUrl = route('user.dashboard'); 
			}

			Mail::to($user->email)->send(new WelcomeMail($user));

			return response()->json([
				'status'   => true,
				'message'  => 'User registered successfully',
				'redirect' => $redirectUrl
			]);  
		}
	}
	
	public function ajaxLogin(Request $request){
		$validator = Validator::make($request->all(), [
			'email' => 'required|email',
			'password' => 'required|min:6',
		]);

		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'errors' => $validator->errors()
			], 422);
		}

		$credentials = $request->only('email', 'password');
		$remember = $request->has('rememberMe') ? true : false;

		if (Auth::attempt($credentials, $remember)) {
			$request->session()->regenerate();

			$user = Auth::user();
			
			$logged_user = User::find($user->id);
			
			if($logged_user->role == 1 || $logged_user->role == 2 || $logged_user->role == 4){
				$redirectUrl = route('admin.dashboard');
			} else {
				$redirectUrl = route('user.dashboard'); 
			}

			return response()->json([
				'status' => true,
				'message' => 'Login successful',
				'redirect' => $redirectUrl
			]);
		} 

		return response()->json([
			'status' => false,
			'errors' => ['email' => ['Invalid email or password']]
		], 422);
	}
	
	public function logout(Request $request){
        Auth::logout(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken(); 
		return redirect()->route('showLogin')->with('success', 'Logged out successfully!');
		
    }
	
	public function showResetPassword(Request $request)
	{
		return view('auth.reset-password', [
			'token' => $request->token,
			'email' => $request->email
		]);
	}
	
	public function resetPassword(Request $request)
	{
		$request->validate([
			'token' => 'required',
			'email' => 'required|email',
			'password' => 'required|min:6|confirmed',
		]);

		$record = DB::table('password_reset_tokens')
			->where('email', $request->email)
			->first();

		if (!$record) {
			return back()->with('error', 'Invalid reset request.');
		}

		if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {

			DB::table('password_reset_tokens')
				->where('email', $request->email)
				->delete();

			return back()->with('error', 'Reset link has expired.');
		}

		if (!Hash::check($request->token, $record->token)) {
			return back()->with('error', 'Invalid or modified token.');
		}

		$user = User::where('email', $request->email)->first();

		if (!$user) {
			return back()->with('error', 'User not found.');
		}

		$user->password = Hash::make($request->password);
		$user->save();

		DB::table('password_reset_tokens')
			->where('email', $request->email)
			->delete();

		return redirect()->route('showLogin')
			->with('success', 'Password reset successful.');
	}

}