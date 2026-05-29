<h1>Posts List</h1>

@foreach($posts as $post)

<h3>{{ $post->title }}</h3>

<p>User: {{ $post->user->name }}</p>

<p>Category: {{ $post->category->name }}</p>

<p>Comments Count: {{ $post->comments_count }}</p>



@endforeach