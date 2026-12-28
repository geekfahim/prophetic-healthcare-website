@extends('admin.layout')
@section('title', __('admin.users'))
@section('content')
<div class="container-xl py-4 py-md-5">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <h1 class="mb-0">{{ __('admin.users') }}</h1>
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>{{ __('admin-users.add') }}</a>
    </div>
    @include('admin.users.feedback')
    <div class="table-responsive bg-white border rounded-3 mb-3">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">{{ __('admin-users.name') }}</th>
                    <th scope="col">{{ __('admin.email') }}</th>
                    <th scope="col"><span class="visually-hidden">{{ __('admin-users.edit') }}</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            {{ $user->name }}
                            @if ($user->is(auth('admin')->user()))
                                <span class="ms-1 text-body-secondary small">({{ __('admin-users.you') }})</span>
                            @endif
                        </td>
                        <td class="text-break">{{ $user->email }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}" aria-label="{{ __('admin-users.edit_account', ['name' => $user->name]) }}">
                                <i class="bi bi-pencil me-1" aria-hidden="true"></i>{{ __('admin-users.edit') }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links('pagination::bootstrap-5') }}
</div>
@endsection
