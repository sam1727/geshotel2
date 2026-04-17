@extends('layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <form action="{{ route('user.update', $user->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header">Modifier utilisateur</div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" placeholder="Entre le nom" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" placeholder="Entre le email" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <select name="role_id" class="form-control">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                            {{ $role->profile }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="container">
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
