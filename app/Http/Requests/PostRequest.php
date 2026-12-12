<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validacion de las notas, la uso tanto al crear como al editar
class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // los permisos ya los controla el middleware de rol y la policy
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
            // una URL http/https o una foto guardada en public/img (asi no entra un javascript: o algo raro)
            'imagen_url' => ['nullable', 'max:255', 'regex:/^(https?:\/\/\S+|img\/[\w\-.]+)$/'],
            'category_id' => 'required|integer|exists:categories,id',
            'estado' => 'required|in:borrador,publicado',
            'tags' => 'nullable|array',
            'tags.*' => 'integer|exists:tags,id',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'La nota necesita un título.',
            'contenido.required' => 'El cuerpo de la nota no puede quedar vacío.',
            'imagen_url.regex' => 'La imagen tiene que ser una URL (http o https) o una foto de la carpeta img/.',
            'category_id.exists' => 'La categoría elegida no existe.',
            'estado.in' => 'El estado solo puede ser borrador o publicado.',
        ];
    }
}
