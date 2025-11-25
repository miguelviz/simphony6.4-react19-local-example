import { useEffect, useState } from 'react';
import {
  Container,
  Box,
  Typography,
  Paper,
  Tabs,
  Tab,
  Alert,
} from '@mui/material';
import FavoriteBorderIcon from '@mui/icons-material/FavoriteBorder';
import LoginIcon from '@mui/icons-material/Login';
import { api } from './api/client';
import { RequestOtpForm } from './components/RequestOtpForm';
import { VerifyOtpForm } from './components/VerifyOtpForm';
import "./App.css";

function App() {
  const [tab, setTab] = useState(0);
  const [healthStatus, setHealthStatus] = useState<string | null>(null);
  const [healthError, setHealthError] = useState<string | null>(null);

  useEffect(() => {
    (async () => {
      try {
        const res = await api.health();
        setHealthStatus(res.status);
      } catch (err: any) {
        setHealthError(err.message ?? 'Error al consultar /health');
      }
    })();
  }, []);

  return (
    <Container maxWidth="sm" sx={{ mt: 4, mb: 4 }}>
      <Paper sx={{ p: 3 }}>
        <Box mb={2}>
          <Typography variant="h5" component="h1" gutterBottom>
            Symfony OTP Demo (REST + Session)
          </Typography>

          {healthStatus && (
            <Alert severity="success">
              Backend health: <strong>{healthStatus}</strong>
            </Alert>
          )}

          {healthError && <Alert severity="error">{healthError}</Alert>}
        </Box>

        <Tabs
          value={tab}
          onChange={(_, value) => setTab(value)}
          sx={{ mb: 2 }}
        >
          <Tab label="Solicitar OTP" icon={<LoginIcon />} iconPosition="start" />
          <Tab
            label="Verificar OTP / Me"
            icon={<FavoriteBorderIcon />}
            iconPosition="start"
          />
        </Tabs>

        {tab === 0 && <RequestOtpForm />}
        {tab === 1 && <VerifyOtpForm />}
      </Paper>
    </Container>
  );
}

export default App;
