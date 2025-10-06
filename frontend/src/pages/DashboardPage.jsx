import { useAuth } from '../contexts/AuthContext';
import { useNavigate } from 'react-router-dom';
import '../styles/Dashboard.css';

const DashboardPage = () => {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  const handleLogout = () => {
    logout();
    navigate('/login');
  };

  return (
    <div className="dashboard-container">
      <header className="dashboard-header">
        <h1>Plateforme d'apprentissage POO PHP</h1>
        <div className="user-menu">
          <span className="user-info">
            Bienvenue, <strong>{user?.first_name || user?.username}</strong>
          </span>
          <button onClick={handleLogout} className="btn btn-secondary">
            Déconnexion
          </button>
        </div>
      </header>

      <main className="dashboard-main">
        <div className="welcome-card">
          <h2>Bienvenue sur votre espace d'apprentissage !</h2>
          <p>Vous êtes connecté avec succès.</p>

          <div className="user-details">
            <h3>Informations du compte</h3>
            <div className="info-grid">
              <div className="info-item">
                <label>Nom d'utilisateur:</label>
                <span>{user?.username}</span>
              </div>
              <div className="info-item">
                <label>Email:</label>
                <span>{user?.email}</span>
              </div>
              <div className="info-item">
                <label>Prénom:</label>
                <span>{user?.first_name || '-'}</span>
              </div>
              <div className="info-item">
                <label>Nom:</label>
                <span>{user?.last_name || '-'}</span>
              </div>
              <div className="info-item">
                <label>Rôle:</label>
                <span className="badge">{user?.role}</span>
              </div>
              <div className="info-item">
                <label>Compte actif:</label>
                <span className={user?.is_active ? 'status-active' : 'status-inactive'}>
                  {user?.is_active ? 'Oui' : 'Non'}
                </span>
              </div>
            </div>
          </div>

          <div className="quick-start">
            <h3>Démarrage rapide</h3>
            <p>Les modules de cours seront bientôt disponibles ici.</p>
            <div className="placeholder-modules">
              <div className="placeholder-card">
                <h4>Module 1: Fondamentaux de la POO</h4>
                <p>À venir...</p>
              </div>
              <div className="placeholder-card">
                <h4>Module 2: Encapsulation</h4>
                <p>À venir...</p>
              </div>
              <div className="placeholder-card">
                <h4>Module 3: Héritage</h4>
                <p>À venir...</p>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  );
};

export default DashboardPage;
