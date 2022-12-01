<?php

namespace App\Http\Controllers\Auth;

use Session;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */

    //default code
    //protected $redirectTo = RouteServiceProvider::HOME;

    protected function redirectTo()
    {
        $redirect = RouteServiceProvider::HOME;
        try{
            if(isset(Session::get('reservation')['type_id'])){
                $type_id=Session::get('reservation')['type_id'];
                $redirect=url('reservation/summary?type_id='.$type_id);
                return $redirect;
            }
        } catch (\Exception $e) {
            return $redirect;   
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:8', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
            'zip_code' => ['required', 'min:5'],
            'country' => ['required', 'string'],
            'agree' => ['required'],
        ],[
            'first_name.required'=>'First name is required',
            'last_name.required'=>'Last name is required',
            'agree.required'=>'You must be agree to our Terms & Conditions',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::updateOrCreate([
                'email'=>$data['email']
            ],[
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'address'=>$data['address'],
                'city'=>$data['city'],
                'state'=>$data['state'],
                'zip_code'=>$data['zip_code'],
                'country'=>$data['country'],
                'role'=>'user'
            ]);
    }
    
}
