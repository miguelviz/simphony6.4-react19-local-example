const baseUrl = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000';

async function request(
  path: string,
  options: RequestInit = {}
) {
  const url = `${baseUrl}${path}`;

  const res = await fetch(url, {
    ...options,
    credentials: 'include', // importante para que la cookie de sesión viaje
    headers: {
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
  });

  let data: any = null;
  try {
    // Algunos endpoints devuelven 204 sin body
    data = await res.json();
  } catch {
    data = null;
  }

  if (!res.ok) {
    // Aquí respetamos el protocolo HTTP y solo devolvemos message si viene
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
