<div class="col-12">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">User Management</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body p-0">
            <table class="table table-striped" role="table">
                <thead>
                    <tr>
                        <th style="width: 10px" scope="col">#</th>
                        <th scope="col">Username</th>
                        <th scope="col">Name</th>
                        <th style="width: 200px" scope="col">Tools</th>
                    </tr>
                </thead>
                <tbody>
                        @foreach ($users as $item)
                        <tr class="align-middle">
                            <td>{{$item->id}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->name}}</td>
                            <td>
                            <a class="btn btn-warning mr-2" href="{{ url('/user/'.$item->id.'/edit') }}">Edit</a>
                            <form action="{{ route('user.destroy',$item->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger ml-2" type="submit">Del</button>
                            </form>
                            </td>
                        </tr>
                        @endforeach

                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
</div>
