@extends('admin/layouts/admin-master')
@section('title',!empty($title) ? $title : '')
@section('content')



@endsection
@section('script')
{{--    <script src="{{asset('public/admin-assets/angularjs/libs/echarts/echarts.min.js')}}"></script>--}}
{{--    <script src="{{asset('public/admin-assets/angularjs/libs/echarts/utils.js')}}"></script>--}}
    <script src="{{asset('public/admin-assets/angularjs/dashboardCtrl.js')}}"></script>

    <script>

    </script>
@endsection
