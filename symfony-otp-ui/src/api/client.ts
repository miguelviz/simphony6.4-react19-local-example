const baseUrl = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000';

async function request(
  path: string,
  options: RequestInit = {}
) {
  const url = `${baseUrl}${path}`;

  const res = await fetch(url, {
    ...options,
    credentials: 'include', // Important: ensures session cookies are sent
    headers: {
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
  });

  let data: any = null;
  try {
    // Handle endpoints that return 204 No Content
    data = await res.json();
  } catch {
    data = null;
  }

  if (!res.ok) {
    // Respect HTTP protocol and return error message if available
    const message =
      data?.message || `Request failed with status ${res.status}`;
    throw new Error(message);
  }

  return data;
}

export const api = {
  health: () => request('/api/health', { method: 'GET' }),

  requestOtp: (accountIdentifier: string) =>
    request('/api/login/request-otp', {
      method: 'POST',
      body: JSON.stringify({ accountIdentifier }),
    }),

  verifyOtp: (accountIdentifier: string, otp: string) =>
    request('/api/login/verify-otp', {
      method: 'POST',
      body: JSON.stringify({ accountIdentifier, otpCode: otp }),
    }),

  me: () => request('/api/me', { method: 'GET' }),
};
