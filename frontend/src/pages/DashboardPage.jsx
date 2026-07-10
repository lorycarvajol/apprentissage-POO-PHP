import { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import { getModules } from '../services/contentService';
import api from '../services/api';
import MainLayout from '../components/layout/MainLayout';
import '../styles/Dashboard.css';

const DashboardPage = () => {
  const { user } = useAuth();
  const [modules, setModules] = useState([]);
  const [loading, setLoading] = useState(true);
  const [stats, setStats] = useState({ total_points: 0, exercices_completed: 0, time_spent_minutes: 0 });

  useEffect(() => {
    fetchModules();
    fetchStats();
  }, []);

  const fetchModules = async () => {
    try {
      const response = await getModules();
      setModules(response.modules || []);
    } catch (error) {
      console.error('Erreur lors du chargement des modules:', error);
    } finally {
      setLoading(false);
    }
  };

  const fetchStats = async () => {
    try {
      const response = await api.get('/dashboard/stats');
      setStats(response.data);
    } catch (error) {
      console.error('Erreur lors du chargement des statistiques:', error);
    }
  };

  const formatTimeSpent = (minutes) => {
    if (minutes < 60) return `${minutes}min`;
    return `${Math.floor(minutes / 60)}h${String(minutes % 60).padStart(2, '0')}`;
  };

  const formatDate = (dateString) => {
    if (!dateString) return 'Jamais';
    return new Date(dateString).toLocaleDateString('fr-FR', {
      day: '2-digit',
      month: 'long',
      year: 'numeric'
    });
  };

  return (
    <MainLayout>
      <div className="dashboard-page">
        {/* Hero Section */}
        <section className="dashboard-hero">
          <div className="hero-content">
            <h1>Bonjour, {user?.first_name || user?.username} ! 👋</h1>
            <p className="hero-subtitle">Bienvenue sur votre plateforme d'apprentissage POO PHP</p>
          </div>
        </section>

        {/* Quick Stats */}
        <section className="dashboard-stats">
          <div className="stat-card">
            <div className="stat-icon">📚</div>
            <div className="stat-content">
              <h3>{modules.length}</h3>
              <p>Modules disponibles</p>
            </div>
          </div>

          <div className="stat-card">
            <div className="stat-icon">⏱️</div>
            <div className="stat-content">
              <h3>{formatTimeSpent(stats.time_spent_minutes)}</h3>
              <p>Temps d'apprentissage</p>
            </div>
          </div>

          <div className="stat-card">
            <div className="stat-icon">✅</div>
            <div className="stat-content">
              <h3>{stats.exercices_completed}</h3>
              <p>Exercices complétés</p>
            </div>
          </div>

          <div className="stat-card">
            <div className="stat-icon">⭐</div>
            <div className="stat-content">
              <h3>{stats.total_points}</h3>
              <p>Points gagnés</p>
            </div>
          </div>
        </section>

        {/* Modules Overview */}
        <section className="dashboard-section">
          <div className="section-header">
            <h2>Commencez votre apprentissage</h2>
            <Link to="/modules" className="btn-view-all">
              Voir tous les modules →
            </Link>
          </div>

          {loading ? (
            <div className="loading-state">
              <div className="spinner"></div>
              <p>Chargement des modules...</p>
            </div>
          ) : modules.length > 0 ? (
            <div className="modules-preview">
              {modules.slice(0, 3).map((module) => (
                <Link
                  key={module.id}
                  to={`/modules/${module.id}`}
                  className="module-preview-card"
                >
                  <div className="module-preview-header">
                    <span className="module-preview-badge">Module {module.order_index}</span>
                  </div>
                  <h3 className="module-preview-title">{module.title}</h3>
                  <p className="module-preview-description">
                    {module.description || 'Découvrez ce module de formation'}
                  </p>
                  <div className="module-preview-footer">
                    <span className="preview-link-text">Commencer →</span>
                  </div>
                </Link>
              ))}
            </div>
          ) : (
            <div className="empty-state">
              <p>Aucun module disponible pour le moment</p>
            </div>
          )}
        </section>

        {/* Account Info */}
        <section className="dashboard-section">
          <h2>Informations du compte</h2>
          <div className="info-card">
            <div className="info-row">
              <span className="info-label">Nom d'utilisateur</span>
              <span className="info-value">{user?.username}</span>
            </div>
            <div className="info-row">
              <span className="info-label">Email</span>
              <span className="info-value">{user?.email}</span>
            </div>
            <div className="info-row">
              <span className="info-label">Rôle</span>
              <span className="info-value">
                <span className={`role-badge role-${user?.role}`}>
                  {user?.role === 'admin' ? 'Administrateur' : 'Étudiant'}
                </span>
              </span>
            </div>
            <div className="info-row">
              <span className="info-label">Membre depuis</span>
              <span className="info-value">{formatDate(user?.created_at)}</span>
            </div>
            <div className="info-row">
              <span className="info-label">Dernière connexion</span>
              <span className="info-value">{formatDate(user?.last_login_at)}</span>
            </div>
          </div>
        </section>
      </div>
    </MainLayout>
  );
};

export default DashboardPage;
