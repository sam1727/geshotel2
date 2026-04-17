@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="col-md-12 p-2">
            <a href="{{ route('Role.register') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
            </a>
        </div>
    <div class="card-header">Liste des rôles</div>
    <div class="card-body">
    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Pseudo</th>
                <th>Fonction</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>{{ $role->codebin }}</td>
                <td>{{ $role->profile }}</td>
                <td>
                    <a href="{{ route('Role.edit', $role->id) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('Role.destroy', $role->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection
