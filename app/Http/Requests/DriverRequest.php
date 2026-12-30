<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class DriverRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $route = $this->route();
        $user_id = ($route && $route->hasParameter('driver')) ? $route->parameter('driver') : null;

        // On the API the record being written is the authenticated account
        // (driver-register completes the user the token belongs to); that route
        // has no {driver} parameter, so take the id from the token.
        if (!$user_id && $this->is('api/*') && $this->user()) {
            $user_id = $this->user()->id;
        }

        $ignore = $user_id ? ',' . $user_id : '';

        // The unique index on users stops a duplicate at the database, which
        // surfaces as a 500 on the form. Catch it here instead, ignoring the
        // record being edited so a user can keep their own values.
        return [
            'email'          => 'nullable|email|unique:users,email' . $ignore,
            'username'       => 'nullable|unique:users,username' . $ignore,
            'contact_number' => 'nullable|max:20|unique:users,contact_number' . $ignore,
        ];
    }

    public function messages()
    {
        return [
            'userProfile.dob.*'  =>'DOB is required.',
        ];
    }

     /**
     * @param Validator $validator
     */
    protected function failedValidation(Validator $validator) {
        $data = [
            'status' => true,
            'message' => $validator->errors()->first(),
            'all_message' =>  $validator->errors()
        ];

        if ( request()->is('api*')){
           throw new HttpResponseException( response()->json($data,422) );
        }

        if ($this->ajax()) {
            throw new HttpResponseException(response()->json($data,422));
        } else {
            throw new HttpResponseException(redirect()->back()->withInput()->with('errors', $validator->errors()));
        }
    }
}
