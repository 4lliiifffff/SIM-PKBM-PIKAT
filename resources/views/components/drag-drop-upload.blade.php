@include('komponen.drag-drop-upload', [
    'name' => $name ?? 'gambar',
    'label' => $label ?? null,
    'default' => $default ?? null,
    'accept' => $accept ?? 'image/*',
    'required' => $required ?? false,
    'hint' => $hint ?? 'Format: JPG, PNG, WebP (Maks 5MB)',
    'height' => $height ?? 'h-32',
])
