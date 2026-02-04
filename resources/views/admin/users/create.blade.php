@extends('admin.layout.master')
@section('content')
    <div class="content">
        <div class="text-right mb-3">
            <a href="{{ route('users.index') }}" rel="noopener noreferrer" class="btn btn-primary">Go to Users List</a>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        <div class="header">
                            <h3 class="title">Create User</h3>
                        </div>
                        <div class="content">
                            <form action="{{ route('store') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Name:</label>
                                            <input type="name" class="form-control border-input" placeholder="User Name" name="name">
                                        </div>
                                        <div class="form-group">
                                            <label>Email:</label>
                                            <input type="email" class="form-control border-input" name="email">
                                        </div>
                                        <div class="form-group">
                                            <label>Password:</label>
                                            <input type="password" class="form-control border-input" name="password">
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <button type="submit" class="btn btn-info btn-fill btn-wd">Add User</button>
                                </div>
                                <div class="clearfix"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
