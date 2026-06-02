use Illuminate\Support\Facades\Auth;

public function test_home_redirects_to_dashboard(): void
{
    $user = User::factory()->create();

    // ✅ force login with correct guard
    $this->actingAs($user, 'web');

    $response = $this->get('/');

    $response->assertRedirect('/dashboard');
}