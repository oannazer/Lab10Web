<?php
declare(strict_types=1);

final class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;
    private array $values = [];

    public function __construct(string $action = '', string $submit = 'Simpan')
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(string $name, string $label, string $type = 'text', array $options = [], array $attributes = []): void
    {
        $allowed = ['text', 'password', 'date', 'textarea', 'select', 'radio', 'checkbox'];
        $this->fields[] = [
            'name' => $name,
            'label' => $label,
            'type' => in_array($type, $allowed, true) ? $type : 'text',
            'options' => $options,
            'attributes' => $attributes,
        ];
    }

    public function setValues(array $values): void
    {
        $this->values = $values;
    }

    private function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function fieldValue(array $field): mixed
    {
        return $this->values[$field['name']] ?? $field['attributes']['default'] ?? '';
    }

    private function attributes(array $field): string
    {
        $html = '';
        foreach (['required', 'placeholder', 'min', 'max', 'maxlength', 'rows', 'autocomplete'] as $key) {
            if ($key === 'required') {
                if (!empty($field['attributes'][$key])) {
                    $html .= ' required';
                }
                continue;
            }
            if (!array_key_exists($key, $field['attributes']) || $field['attributes'][$key] === '') {
                continue;
            }
            $html .= ' ' . $key . '="' . $this->e($field['attributes'][$key]) . '"';
        }
        return $html;
    }

    private function renderField(array $field): string
    {
        $name = $this->e($field['name']);
        $value = $this->fieldValue($field);
        $attrs = $this->attributes($field);
        $html = '<fieldset class="form-field"><legend>' . $this->e($field['label']) . '</legend>';
        switch ($field['type']) {
            case 'textarea':
                $html .= '<textarea id="' . $name . '" name="' . $name . '"' . $attrs . '>' . $this->e($value) . '</textarea>';
                break;
            case 'select':
                $html .= '<select id="' . $name . '" name="' . $name . '"' . $attrs . '>';
                foreach ($field['options'] as $optionValue => $label) {
                    $selected = (string) $value === (string) $optionValue ? ' selected' : '';
                    $html .= '<option value="' . $this->e($optionValue) . '"' . $selected . '>' . $this->e($label) . '</option>';
                }
                $html .= '</select>';
                break;
            case 'radio':
            case 'checkbox':
                $multiple = $field['type'] === 'checkbox';
                $values = $multiple ? (array) $value : [(string) $value];
                foreach ($field['options'] as $optionValue => $label) {
                    $checked = in_array((string) $optionValue, array_map('strval', $values), true) ? ' checked' : '';
                    $inputName = $name . ($multiple ? '[]' : '');
                    $html .= '<label class="choice"><input type="' . $field['type'] . '" name="' . $inputName . '" value="' . $this->e($optionValue) . '"' . $checked . $attrs . '> ' . $this->e($label) . '</label>';
                }
                break;
            default:
                $html .= '<input id="' . $name . '" type="' . $field['type'] . '" name="' . $name . '"';
                if ($field['type'] !== 'password') {
                    $html .= ' value="' . $this->e($value) . '"';
                }
                $html .= $attrs . '>';
        }
        $html .= '</fieldset>';
        return $html;
    }

    public function displayForm(string $csrf = ''): void
    {
        echo '<form class="form-grid" action="' . $this->e($this->action) . '" method="post">';
        if ($csrf !== '') {
            echo '<input type="hidden" name="_csrf" value="' . $this->e($csrf) . '">';
        }
        foreach ($this->fields as $field) {
            echo $this->renderField($field);
        }
        echo '<div class="form-actions"><button class="button button-primary" type="submit">' . $this->e($this->submit) . '</button></div></form>';
    }
}
