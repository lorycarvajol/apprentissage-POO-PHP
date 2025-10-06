import { useState } from 'react';
import MainLayout from '../components/layout/MainLayout';
import ModuleManager from '../components/admin/ModuleManager';
import ChapitreManager from '../components/admin/ChapitreManager';
import TheorieManager from '../components/admin/TheorieManager';
import ExerciceManager from '../components/admin/ExerciceManager';
import '../styles/Admin.css';

const AdminPage = () => {
  const [activeTab, setActiveTab] = useState('modules');

  return (
    <MainLayout>
      <div className="admin-page">
        <div className="admin-header">
          <h1>🛠️ Administration</h1>
          <p>Gestion du contenu pédagogique</p>
        </div>

        <div className="admin-tabs">
          <button
            className={`admin-tab ${activeTab === 'modules' ? 'admin-tab-active' : ''}`}
            onClick={() => setActiveTab('modules')}
          >
            📚 Modules
          </button>
          <button
            className={`admin-tab ${activeTab === 'chapitres' ? 'admin-tab-active' : ''}`}
            onClick={() => setActiveTab('chapitres')}
          >
            📖 Chapitres
          </button>
          <button
            className={`admin-tab ${activeTab === 'theories' ? 'admin-tab-active' : ''}`}
            onClick={() => setActiveTab('theories')}
          >
            📝 Théories
          </button>
          <button
            className={`admin-tab ${activeTab === 'exercices' ? 'admin-tab-active' : ''}`}
            onClick={() => setActiveTab('exercices')}
          >
            💻 Exercices
          </button>
        </div>

        <div className="admin-content">
          {activeTab === 'modules' && <ModuleManager />}
          {activeTab === 'chapitres' && <ChapitreManager />}
          {activeTab === 'theories' && <TheorieManager />}
          {activeTab === 'exercices' && <ExerciceManager />}
        </div>
      </div>
    </MainLayout>
  );
};

export default AdminPage;
