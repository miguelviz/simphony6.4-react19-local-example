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
import KeyIcon from '@mui/icons-material/Key';
import PersonIcon from '@mui/icons-material/Person';

export function VerifyOtpForm() {
  const [account, setAccount] = useState('mike@example.com');
  const [otp, setOtp] = useState('');
  const [loading, setLoading] = useState(false);
  const [meLoading, setMeLoading] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [infoMsg, setInfoMsg] = useState<string | null>(null);

  const handleVerify = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoading(true);
    setErrorMsg(null);
    setInfoMsg(null);

    try {
      const data = await api.verifyOtp(account, otp);
      setInfoMsg(
        `OTP OK. Sesión creada para ${data.accountIdentifier} (roles: ${data.roles?.join(
          ', '
        )})`
      );
    } catch (err: any) {
      setErrorMsg(err.message ?? 'Error al verificar OTP');
    } finally {
      setLoading(false);
    }
  };

  const handleMe = async () => {
    setMeLoading(true);
    setErrorMsg(null);
    setInfoMsg(null);

    try {
      const me = await api.me();
      const roles = me.roles && me.roles.length > 0 ? 
      me.roles?.join(
          ', '
      ) : "Usuario sin roles"
      setInfoMsg(
        `Usuario actual: ${me.accountIdentifier} (${me.id}) Roles: ${roles}`
      );
    } catch (err: any) {
      setErrorMsg(err.message ?? 'Error al consultar /me');
    } finally {
      setMeLoading(false);
    }
  };

  return (
    <Box component="form" onSubmit={handleVerify} noValidate>
      <Stack spacing={2}>
        <Typography variant="h6" component="h2">
          Verificar OTP y probar sesión
        </Typography>

        <TextField
          label="Cuenta / Email"
          value={account}
          onChange={(e) => setAccount(e.target.value)}
          fullWidth
          InputProps={{
            startAdornment: <PersonIcon sx={{ mr: 1 }} />,
          }}
        />

        <TextField
          label="OTP"
          value={otp}
          onChange={(e) => setOtp(e.target.value)}
          fullWidth
          InputProps={{
            startAdornment: <KeyIcon sx={{ mr: 1 }} />,
          }}
        />

        <Stack direction="row" spacing={2}>
          <Button
            type="submit"
            variant="contained"
            disabled={loading || !account || !otp}
          >
            {loading ? 'Verificando...' : 'Verificar OTP'}
          </Button>

          <Button
            type="button"
            variant="outlined"
            onClick={handleMe}
            disabled={meLoading}
          >
            {meLoading ? 'Consultando /me...' : 'Probar /me'}
          </Button>
        </Stack>

        {infoMsg && <Alert severity="info">{infoMsg}</Alert>}
        {errorMsg && <Alert severity="error">{errorMsg}</Alert>}
      </Stack>
    </Box>
  );
}
