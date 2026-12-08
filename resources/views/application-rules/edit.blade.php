@extends('layouts.app')
@section('title', 'Edit Application Assignment Rules')
@push('head')
<style>
.ar-editor-page{width:100%;max-width:1100px;margin:0 auto;padding:10px 4px 34px;color:#1f2937}.ar-editor-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px}.ar-editor-title{margin:0;color:#17385f;font-size:22px;font-weight:500}.ar-editor-card{margin-bottom:14px;padding:18px;border:1px solid #e2e8f0;border-radius:13px;background:#fff;box-shadow:0 5px 18px rgba(15,35,65,.045)}.ar-editor-card h2{margin:0 0 13px;color:#23436d;font-size:14px;font-weight:600}.ar-field{display:grid;gap:6px;margin-bottom:12px}.ar-field label{color:#52657e;font-size:10px;font-weight:600;letter-spacing:.045em;text-transform:uppercase}.ar-field input,.ar-field textarea{width:100%;min-height:39px;padding:9px 11px;border:1px solid #d8e1eb;border-radius:8px;background:#fff;color:#1f2937;font-family:inherit;font-size:12px;font-weight:400;line-height:1.5}.ar-field textarea{min-height:76px;resize:vertical}.ar-field input:focus,.ar-field textarea:focus{outline:none;border-color:#7da5d7;box-shadow:0 0 0 3px rgba(37,99,235,.08)}.ar-editor-row{display:grid;grid-template-columns:minmax(180px,.65fr) minmax(0,2fr) auto;align-items:start;gap:10px;padding:11px 0;border-top:1px solid #edf1f5}.ar-editor-rule{padding:14px 0;border-top:1px solid #edf1f5}.ar-help{color:#8190a4;font-size:10px;line-height:1.5}.ar-editor-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:35px;padding:0 11px;border:1px solid #d6e0ec;border-radius:8px;background:#fff;color:#334155;font-size:10px;font-weight:500;text-decoration:none;cursor:pointer}.ar-editor-btn:hover{background:#f5f8fc;border-color:#b9cbe0}.ar-editor-primary{background:#21436d;border-color:#21436d;color:#fff}.ar-editor-primary:hover{background:#173557;color:#fff}.ar-editor-danger{color:#b91c1c;border-color:#f1d1d1}.ar-editor-actions{display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap}@media(max-width:700px){.ar-editor-row{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
@php
    $editorDefinitions = old('definitions', $document['definitions']);
    $editorRules = old('rules', collect($document['rules'])->map(fn($rule) => ['heading' => $rule['heading'] ?? '', 'body' => implode("\n", $rule['bullets'] ?? [])])->all());
@endphp
<div class="ar-editor-page">
    <div class="ar-editor-head"><div><h1 class="ar-editor-title">Edit Application Assignment Rules</h1><div class="ar-help">Publishing creates a new version. Earlier versions are retained and can be restored.</div></div><a class="ar-editor-btn" href="{{ route('application-rules.index') }}">Cancel</a></div>
    @if($errors->any())<div class="ar-editor-card" style="border-color:#fecaca;background:#fff7f7;color:#991b1b;font-size:11px;">Please review the fields. {{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('application-rules.publish') }}" id="applicationRulesEditor">
        @csrf
        <section class="ar-editor-card"><h2>Document details</h2>
            <div class="ar-field"><label for="ar-title">Document title</label><input id="ar-title" name="title" value="{{ old('title', $document['title']) }}" required maxlength="255"></div>
            <div class="ar-field"><label for="ar-subtitle">Subtitle</label><input id="ar-subtitle" name="subtitle" value="{{ old('subtitle', $document['subtitle']) }}" maxlength="255"></div>
            <div class="ar-field"><label for="ar-intro">Introduction</label><textarea id="ar-intro" name="intro" required maxlength="3000">{{ old('intro', $document['intro']) }}</textarea></div>
        </section>
        <section class="ar-editor-card"><h2>Definitions</h2><div id="arDefinitions">
            @foreach($editorDefinitions as $index => $definition)
                <div class="ar-editor-row"><div class="ar-field"><label>Term</label><input name="definitions[{{ $index }}][term]" value="{{ $definition['term'] ?? '' }}" required maxlength="120"></div><div class="ar-field"><label>Definition</label><textarea name="definitions[{{ $index }}][definition]" required maxlength="1500">{{ $definition['definition'] ?? '' }}</textarea></div><button class="ar-editor-btn ar-editor-danger ar-remove-row" type="button">Remove</button></div>
            @endforeach
        </div><button class="ar-editor-btn" type="button" id="arAddDefinition">+ Add definition</button></section>
        <section class="ar-editor-card"><h2>Assignment rules</h2><p class="ar-help">Enter one bullet point per line. Rule headings and wording are published exactly as entered.</p><div id="arRules">
            @foreach($editorRules as $index => $rule)
                <div class="ar-editor-rule"><div class="ar-field"><label>Rule heading</label><input name="rules[{{ $index }}][heading]" value="{{ $rule['heading'] ?? '' }}" required maxlength="255"></div><div class="ar-field"><label>Bullet points (one per line)</label><textarea name="rules[{{ $index }}][body]" required maxlength="12000">{{ $rule['body'] ?? '' }}</textarea></div><button class="ar-editor-btn ar-editor-danger ar-remove-rule" type="button">Remove rule</button></div>
            @endforeach
        </div><button class="ar-editor-btn" type="button" id="arAddRule">+ Add rule</button></section>
        <section class="ar-editor-card"><h2>Version note</h2><div class="ar-field"><label for="ar-change-summary">Summary of changes</label><input id="ar-change-summary" name="change_summary" value="{{ old('change_summary') }}" maxlength="500" placeholder="Describe what changed in this version"></div><div class="ar-help">The original uploaded PDF remains available unchanged as the permanent reference copy.</div></section>
        <div class="ar-editor-actions"><a class="ar-editor-btn" href="{{ route('application-rules.index') }}">Cancel</a><button class="ar-editor-btn ar-editor-primary" type="submit" onclick="return confirm('Publish these rules as a new version? The previous version will remain in history.')">Publish New Version</button></div>
    </form>
</div>
<template id="arDefinitionTemplate"><div class="ar-editor-row"><div class="ar-field"><label>Term</label><input name="definitions[__INDEX__][term]" required maxlength="120"></div><div class="ar-field"><label>Definition</label><textarea name="definitions[__INDEX__][definition]" required maxlength="1500"></textarea></div><button class="ar-editor-btn ar-editor-danger ar-remove-row" type="button">Remove</button></div></template>
<template id="arRuleTemplate"><div class="ar-editor-rule"><div class="ar-field"><label>Rule heading</label><input name="rules[__INDEX__][heading]" required maxlength="255"></div><div class="ar-field"><label>Bullet points (one per line)</label><textarea name="rules[__INDEX__][body]" required maxlength="12000"></textarea></div><button class="ar-editor-btn ar-editor-danger ar-remove-rule" type="button">Remove rule</button></div></template>
<script>
(function(){
    const definitions=document.getElementById('arDefinitions'), rules=document.getElementById('arRules');
    let definitionIndex=definitions.querySelectorAll('.ar-editor-row').length, ruleIndex=rules.querySelectorAll('.ar-editor-rule').length;
    document.getElementById('arAddDefinition').addEventListener('click',function(){definitions.insertAdjacentHTML('beforeend',document.getElementById('arDefinitionTemplate').innerHTML.replaceAll('__INDEX__',definitionIndex++));});
    document.getElementById('arAddRule').addEventListener('click',function(){rules.insertAdjacentHTML('beforeend',document.getElementById('arRuleTemplate').innerHTML.replaceAll('__INDEX__',ruleIndex++));});
    document.addEventListener('click',function(event){const d=event.target.closest('.ar-remove-row'),r=event.target.closest('.ar-remove-rule');if(d&&definitions.querySelectorAll('.ar-editor-row').length>1)d.closest('.ar-editor-row').remove();if(r&&rules.querySelectorAll('.ar-editor-rule').length>1)r.closest('.ar-editor-rule').remove();});
})();
</script>
@endsection
