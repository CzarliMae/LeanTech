@extends('layouts.pos')
@section('title', 'Staff')
@section('header-action')<a class="button button-primary" href="{{ route('staff.create') }}">+ Add staff</a>@endsection
@section('content')
<section class="panel"><div class="panel-heading"><div><p class="pos-kicker">TEAM ACCESS</p><h2>Staff accounts</h2></div><span>{{ $staffMembers->total() }} account(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>Staff member</th><th>Username</th><th>Sales</th><th>Created</th><th></th></tr></thead><tbody>
@foreach($staffMembers as $staff)<tr><td><div class="entity"><div class="avatar">@if($staff->avatar)<img src="{{ asset('storage/'.$staff->avatar) }}" alt="">@else{{ strtoupper(substr($staff->full_name, 0, 1)) }}@endif</div><div><strong>{{ $staff->full_name }}</strong><small>{{ $staff->email ?: 'No email' }}</small></div></div></td><td>{{ '@'.$staff->username }}</td><td>{{ $staff->sales_count }}</td><td>{{ $staff->created_at->format('M d, Y') }}</td><td><div class="row-actions"><a href="{{ route('staff.edit', $staff) }}">Edit</a>@if(auth()->id() !== $staff->id)<form method="POST" action="{{ route('staff.destroy', $staff) }}" onsubmit="return confirm('Archive this staff account?')">@csrf @method('DELETE')<button>Archive</button></form>@endif</div></td></tr>@endforeach
</tbody></table></div>{{ $staffMembers->links() }}</section>
@endsection
