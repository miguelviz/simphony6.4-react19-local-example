import { useState } from 'react';
import { api } from '../api/client';
import {
  Box,
  Button,
  TextField,
  Typography,
  Alert,
  Stack,
} from '@mui/material';
import MailOutlineIcon from '@mui/icons-material/MailOutline';

export function RequestOtpForm() {
  const [account, setAccount] = useState('mike@example.com');
  const [loading, setLoading] = useState(false);
  const [successMsg, setSuccessMsg] = useState<string | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setSuccessMsg(null);
    setErrorMsg(null);

    try {
      await api.requestOtp(account);
      setSuccessMsg(
        'OTP solicitado. Revisa el canal configurado (para la práctica: revisa logs o respuesta).'
      );
    } catch (err: any) {
      setErrorMsg(err.message ?? 'Error al solicitar OTP');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Box component="form" onSubmit={handleSubmit} noValidate>
      <Stack spacing={2}>
        <Typography variant="h6" component="h2">
          Solicitar OTP
        </Typography>

        <TextField
          label="Cuenta / Email"
          value={account}
          onChange={(e) => setAccount(e.target.value)}
          fullWidth
          InputProps={{
            startAdornment: <MailOutlineIcon sx={{ mr: 1 }} />,
          }}
        />

        <Button
          type="submit"
          variant="contained"
          disabled={loading || !account}
        >
          {loading ? 'Enviando...' : 'Enviar OTP'}
        </Button>

        {successMsg && <Alert severity="success">{successMsg}</Alert>}
        {errorMsg && <Alert severity="error">{errorMsg}</Alert>}
      </Stack>
    </Box>
  );
}
