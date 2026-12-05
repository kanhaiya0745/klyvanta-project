<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreContactRequest extends FormRequest { public function authorize(): bool { return true; } public function rules(): array { return ['name'=>['required','string','max:120'],'phone'=>['required','string','max:30','regex:/^[+0-9()\s-]{7,30}$/'],'service'=>['required','string','max:120'],'message'=>['required','string','max:3000'],'website'=>['nullable','size:0']]; } public function messages(): array { return ['website.size'=>'Invalid submission.']; } }
