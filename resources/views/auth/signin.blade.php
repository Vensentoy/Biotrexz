<form action="{{ route('signin.post') }}" method="POST">
    @csrf  {{-- This line is essential! --}}
    
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    
    <button type="submit">Sign In</button>
</form>
