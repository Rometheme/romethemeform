import { createRoot } from './wp';
import './rtmform';
import App from './App';
import './styles/index.css';

const container = document.getElementById('rtmform-root');

if (container) {
  createRoot(container).render(<App />);
}
