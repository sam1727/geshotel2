@extends('layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="col-md-12 p-2">
                 <a href="{{route('user.register')}}" class="btn btn-primary"><i class="fas fa-plus"></i></a>
            </div>
            <div class="card-header">listes des utilisateurs</div>
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Id</th>
                            <th>nom</th>
                            <th>email</th>
                            <th>role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                     <tbody>
                         @foreach($users as $user)
                         <tr>
                           
                                <td>{{$user->id}}</td>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->role_id}}</td>
                                <td>
                                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                               
                                    <form action="{{ route('user.delete', $user) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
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
    </div>
@endsection