@extends('layouts.admin')

@section('title', 'Comments Manager')
@section('page-title', 'Comments List')

@section('content')
<div class="max-w-7xl mx-auto p-6 bg-white shadow rounded-lg">

    {{-- ✅ Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
        <h2 class="text-2xl font-bold text-gray-800">💬 Comments Manager</h2>
        <p class="text-gray-500 text-sm">Manage all user comments and replies efficiently.</p>
    </div>

    {{-- ✅ Success Toast --}}
    @if (session('success'))
        <div id="toast-success"
             class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg flex items-center z-50 animate-fade-in">
            <span>{{ session('success') }}</span>
            <button class="ml-3 text-white text-xl" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    {{-- ✅ Responsive Table --}}
    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table class="min-w-full text-sm sm:text-base border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-3 py-2 text-left">#</th>
                    <th class="border px-3 py-2 text-left">Name</th>
                    <th class="border px-3 py-2 text-left">Comment</th>
                    <th class="border px-3 py-2 text-left">Product</th>
                    <th class="border px-3 py-2 text-left">Replies</th>
                    <th class="border px-3 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                <tr class="hover:bg-gray-50 transition">
                    <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                    <td class="border px-3 py-2 font-semibold text-gray-800">{{ $comment->name }}</td>
                    <td class="border px-3 py-2 text-gray-700">{{ Str::limit($comment->comment_text, 60) }}</td>
                    <td class="border px-3 py-2 text-gray-600">
                        {{ $comment->product ? Str::limit($comment->product->title, 35) : '-' }}
                    </td>

                    {{-- Replies Column --}}
                    <td class="border px-3 py-2 space-y-2">
                        @foreach($comment->replies as $reply)
                        <div id="reply-display-{{ $reply->id }}" 
                             class="bg-gray-100 p-2 rounded flex justify-between items-start sm:items-center">
                            <div class="text-sm sm:text-base">
                                <strong class="text-gray-800">{{ $reply->name }}:</strong>
                                <span class="text-gray-700">{{ $reply->reply_text }}</span>
                            </div>
                            <div class="flex space-x-1 sm:space-x-2 flex-shrink-0">
                                <button onclick="toggleEdit({{ $reply->id }})"
                                        class="bg-yellow-500 text-white px-2 py-1 rounded text-xs hover:bg-yellow-600 transition">
                                    Edit
                                </button>
                                <form action="{{ route('replies.destroy', $reply) }}" method="POST"
                                      onsubmit="return confirm('Delete this reply?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Inline Edit Form --}}
                        <div id="reply-edit-{{ $reply->id }}" class="hidden mt-2">
                            <form method="POST" action="{{ route('replies.update', $reply) }}"
                                  class="flex flex-col sm:flex-row gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="reply_text" value="{{ $reply->reply_text }}"
                                       class="border border-gray-300 rounded px-2 py-1 flex-1 text-sm focus:ring-2 focus:ring-blue-400" required>
                                <div class="flex gap-1">
                                    <button type="submit"
                                            class="bg-green-500 text-white px-3 py-1 rounded text-xs hover:bg-green-600 transition">
                                        Save
                                    </button>
                                    <button type="button" onclick="toggleEdit({{ $reply->id }})"
                                            class="bg-gray-500 text-white px-3 py-1 rounded text-xs hover:bg-gray-600 transition">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                        @endforeach

                        {{-- Reply Button --}}
                        <button onclick="document.getElementById('reply-form-{{ $comment->id }}').classList.toggle('hidden')"
                                class="bg-blue-500 text-white px-2 py-1 rounded mt-2 text-xs hover:bg-blue-600 transition">
                            Reply
                        </button>

                        {{-- Reply Form --}}
                        <div id="reply-form-{{ $comment->id }}" class="hidden mt-2">
                            <form method="POST" action="{{ route('replies.store') }}">
                                @csrf
                                <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                <textarea name="reply_text" rows="2" placeholder="Write your reply..."
                                          class="border border-gray-300 rounded w-full px-2 py-1 text-sm focus:ring-2 focus:ring-blue-400"
                                          required></textarea>
                                <button type="submit"
                                        class="bg-green-500 text-white px-3 py-1 rounded text-xs mt-1 hover:bg-green-600 transition">
                                    Submit
                                </button>
                            </form>
                        </div>
                    </td>

                    {{-- Action --}}
                    <td class="border px-3 py-2 text-center">
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                              onsubmit="return confirm('Delete this comment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded text-xs sm:text-sm hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">
                        No comments found 😅
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- ✅ JS --}}
<script>
    function toggleEdit(id) {
        const editForm = document.getElementById('reply-edit-' + id);
        const display = document.getElementById('reply-display-' + id);
        if (display) display.classList.toggle('hidden');
        if (editForm) editForm.classList.toggle('hidden');
    }
</script>

{{-- ✅ Animation --}}
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.4s ease-out; }
</style>
@endsection
