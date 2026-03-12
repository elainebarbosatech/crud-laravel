<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
  public function rules(): array
{
    $userModel = $this->route('user');


    $id = is_object($userModel) ? $userModel->id : $userModel;

    return [
        
        'assunto' => 'required|string|max:255',
        'name' => 'required|string|max:255',
        'email_solicitante' => 'required|email',
        'prioridade' => 'required',
        'descricao' => 'required|string'
         ];
}
    
public function messages(): array
{
    return [
        'assunto.required' => 'O campo assunto é obrigatório!',
        'name.required' => 'Por favor, preencha o nome do solicitante.',
        'email_solicitante.required' => 'O e-mail não pode ficar em branco.',
        'email_solicitante.email' => 'Digite um e-mail válido.',
        'prioridade.required' => 'Selecione uma prioridade para o chamado.',
        'descricao.required' => 'A descrição é obrigatória.'
    ];
}
}
