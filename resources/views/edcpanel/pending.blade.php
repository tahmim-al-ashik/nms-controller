@extends('edcpanel.layouts')

@section('content')
  <div style="max-width:720px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px">
    <h2 style="margin-top:0">Account pending activation</h2>

    @if(session('status'))
      <div style="padding:10px 12px;border-radius:10px;background:#fef3c7;color:#92400e;margin:12px 0">
        {{ session('status') }}
      </div>
    @else
      <p style="color:#374151">
        You are logged in, but your account is not activated yet.
        Please contact the authority.
      </p>
    @endif

    <div style="margin-top:16px">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="padding:10px 14px;border-radius:10px;border:0;background:#ef4444;color:#fff;font-weight:800;cursor:pointer">
          Logout
        </button>
      </form>
    </div>
  </div>
@endsection
