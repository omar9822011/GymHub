@extends('partials.simple-page')

@section('body')
  <h1>{{ __('محاولات كثيرة') }}</h1>
  <p>{{ __('استنى دقيقة وبعدين جرّب مرة ثانية.') }}</p>
  <a class="btn" href="{{ url('/') }}">{{ __('الصفحة الرئيسية') }}</a>
@endsection
