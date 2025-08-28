@extends('admin.dashboard.master')

@section('content')
    <h1>title : {{ $activity->title }}</h1>
    <p>Description :{{ $activity->body }}</p>
   <td>
    <img src="{{ asset('storage/' . $activity->icone) }}" alt="Icon" width="50" height="50">
   </td>
    <a href="{{ route('admin.activity.index') }}" class="btn btn-secondary">Back to Activities</a>
@endsection
















