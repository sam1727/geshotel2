@extends('layouts.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <form action="{{route('register.save')}}" method="post">
            @csrf 
                 <div class="card">
                     <div class="card-header">Creer utilisateur</div>
                     <div class="card-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="text" class="form-control" name="name" id="" placeholder="Entre le nom" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                             <div class="form-group">
                                    <input type="email" name="email"  class="form-control" id="" placeholder="Entre le email" required>
                             </div>
                        </div>
                        <div class="col-md-12">
                             <div class="form-group">
                                    <input type="password" name="password"   class="form-control" id="" placeholder="Entre le mot de passe" required>
                             </div>
                        </div>
                        <div class="col-md-12">
                             <div class="form-group">
                                    <select name="role_id"  class="form-control" id="">
                                        @foreach($roles as $role)
                                            <option value="{{$role->id}}">{{$role->profile}}</option>
                                        @endforeach
                                    </select>
                             </div>
                        </div>

                        <div class="container">
                            <button type="submit" class="btn btn-success">Enregistre</button>
                        </div>
                     </div> 
                  
                 </div>
            
            </form>
        </div>
    </div>
@endsection