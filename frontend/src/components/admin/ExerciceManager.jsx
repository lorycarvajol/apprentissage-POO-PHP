import { useState, useEffect } from 'react';
import { getChapitres, getExercices } from '../../services/contentService';
import { createExercice, updateExercice, deleteExercice } from '../../services/adminService';

const ExerciceManager = () => {
  const [exercices, setExercices] = useState([]);
  const [chapitres, setChapitres] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [editingExercice, setEditingExercice] = useState(null);
  const [formData, setFormData] = useState({
    chapitre_id: '',
    title: '',
    description: '',
    instructions: '',
    starter_code: '',
    difficulty: 'easy',
    points: '',
    order_index: ''
  });
  const [message, setMessage] = useState({ type: '', text: '' });

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    try {
      setLoading(true);
      const [exercicesResponse, chapitresResponse] = await Promise.all([
        getExercices(),
        getChapitres(false) // Inclure non publiés
      ]);
      setExercices(exercicesResponse.exercices || []);
      setChapitres(chapitresResponse.chapitres || []);
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: 'Erreur lors du chargement des données' });
    } finally {
      setLoading(false);
    }
  };

  const handleOpenModal = (exercice = null) => {
    if (exercice) {
      setEditingExercice(exercice);
      setFormData({
        chapitre_id: exercice.chapitre_id,
        title: exercice.title,
        description: exercice.description || '',
        instructions: exercice.instructions || '',
        starter_code: exercice.starter_code || '',
        difficulty: exercice.difficulty || 'easy',
        points: exercice.points || '',
        order_index: exercice.order_index
      });
    } else {
      setEditingExercice(null);
      setFormData({
        chapitre_id: chapitres.length > 0 ? chapitres[0].id : '',
        title: '',
        description: '',
        instructions: '',
        starter_code: '',
        difficulty: 'easy',
        points: '',
        order_index: exercices.length + 1
      });
    }
    setShowModal(true);
    setMessage({ type: '', text: '' });
  };

  const handleCloseModal = () => {
    setShowModal(false);
    setEditingExercice(null);
    setFormData({
      chapitre_id: '',
      title: '',
      description: '',
      instructions: '',
      starter_code: '',
      difficulty: 'easy',
      points: '',
      order_index: ''
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!formData.chapitre_id) {
      setMessage({ type: 'error', text: 'Veuillez sélectionner un chapitre' });
      return;
    }

    try {
      if (editingExercice) {
        await updateExercice(editingExercice.id, formData);
        setMessage({ type: 'success', text: 'Exercice mis à jour avec succès' });
      } else {
        await createExercice(formData);
        setMessage({ type: 'success', text: 'Exercice créé avec succès' });
      }

      handleCloseModal();
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const handleDelete = async (id) => {
    if (!window.confirm('Êtes-vous sûr de vouloir supprimer cet exercice ?')) {
      return;
    }

    try {
      await deleteExercice(id);
      setMessage({ type: 'success', text: 'Exercice supprimé avec succès' });
      fetchData();
    } catch (error) {
      console.error('Erreur:', error);
      setMessage({ type: 'error', text: `Erreur: ${error.response?.data?.error || error.message}` });
    }
  };

  const getChapitreName = (chapitreId) => {
    const chapitre = chapitres.find(c => c.id === chapitreId);
    return chapitre ? chapitre.title : 'Chapitre inconnu';
  };

  const getDifficultyLabel = (difficulty) => {
    const labels = {
      easy: 'Facile',
      medium: 'Moyen',
      hard: 'Difficile'
    };
    return labels[difficulty] || difficulty;
  };

  const getDifficultyBadgeClass = (difficulty) => {
    const classes = {
      easy: 'badge-success',
      medium: 'badge-warning',
      hard: 'badge-danger'
    };
    return classes[difficulty] || 'badge-warning';
  };

  if (loading) {
    return <div style={{ textAlign: 'center', padding: '40px' }}><div className="spinner"></div></div>;
  }

  return (
    <div>
      <div className="manager-header">
        <h2>Gestion des Exercices</h2>
        <button className="btn btn-primary" onClick={() => handleOpenModal()}>
          + Nouvel Exercice
        </button>
      </div>

      {message.text && (
        <div className={`alert alert-${message.type}`}>
          {message.text}
        </div>
      )}

      {exercices.length === 0 ? (
        <div className="empty-state">
          <h3>Aucun exercice</h3>
          <p>Commencez par créer votre premier exercice</p>
        </div>
      ) : (
        <table className="admin-table">
          <thead>
            <tr>
              <th>Ordre</th>
              <th>Chapitre</th>
              <th>Titre</th>
              <th>Difficulté</th>
              <th>Points</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {exercices.map((exercice) => (
              <tr key={exercice.id}>
                <td>{exercice.order_index}</td>
                <td><strong>{getChapitreName(exercice.chapitre_id)}</strong></td>
                <td><strong>{exercice.title}</strong></td>
                <td>
                  <span className={`badge ${getDifficultyBadgeClass(exercice.difficulty)}`}>
                    {getDifficultyLabel(exercice.difficulty)}
                  </span>
                </td>
                <td>{exercice.points || '-'}</td>
                <td>
                  <div className="admin-table-actions">
                    <button
                      className="btn btn-sm btn-secondary"
                      onClick={() => handleOpenModal(exercice)}
                    >
                      Modifier
                    </button>
                    <button
                      className="btn btn-sm btn-danger"
                      onClick={() => handleDelete(exercice.id)}
                    >
                      Supprimer
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      )}

      {showModal && (
        <div className="modal-overlay" onClick={handleCloseModal}>
          <div className="modal" onClick={(e) => e.stopPropagation()}>
            <div className="modal-header">
              <h3>{editingExercice ? 'Modifier l\'exercice' : 'Nouvel exercice'}</h3>
            </div>

            <form onSubmit={handleSubmit}>
              <div className="modal-body">
                <div className="form-group">
                  <label className="form-label">Chapitre *</label>
                  <select
                    className="form-control"
                    value={formData.chapitre_id}
                    onChange={(e) => setFormData({ ...formData, chapitre_id: parseInt(e.target.value) })}
                    required
                  >
                    <option value="">Sélectionnez un chapitre</option>
                    {chapitres.map((chapitre) => (
                      <option key={chapitre.id} value={chapitre.id}>
                        {chapitre.title}
                      </option>
                    ))}
                  </select>
                </div>

                <div className="form-group">
                  <label className="form-label">Titre *</label>
                  <input
                    type="text"
                    className="form-control"
                    value={formData.title}
                    onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                    required
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Description</label>
                  <textarea
                    className="form-control"
                    value={formData.description}
                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                    placeholder="Description courte de l'exercice..."
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Instructions</label>
                  <textarea
                    className="form-control"
                    style={{ minHeight: '150px' }}
                    value={formData.instructions}
                    onChange={(e) => setFormData({ ...formData, instructions: e.target.value })}
                    placeholder="Instructions détaillées pour l'exercice..."
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Code de départ</label>
                  <textarea
                    className="form-control"
                    style={{ minHeight: '200px', fontFamily: 'monospace', fontSize: '13px' }}
                    value={formData.starter_code}
                    onChange={(e) => setFormData({ ...formData, starter_code: e.target.value })}
                    placeholder="<?php&#10;&#10;// Code de départ pour l'exercice&#10;&#10;?>"
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Difficulté *</label>
                  <select
                    className="form-control"
                    value={formData.difficulty}
                    onChange={(e) => setFormData({ ...formData, difficulty: e.target.value })}
                    required
                  >
                    <option value="easy">Facile</option>
                    <option value="medium">Moyen</option>
                    <option value="hard">Difficile</option>
                  </select>
                </div>

                <div className="form-group">
                  <label className="form-label">Points</label>
                  <input
                    type="number"
                    className="form-control"
                    value={formData.points}
                    onChange={(e) => setFormData({ ...formData, points: parseInt(e.target.value) })}
                    min="0"
                    placeholder="Ex: 10"
                  />
                </div>

                <div className="form-group">
                  <label className="form-label">Ordre d'affichage *</label>
                  <input
                    type="number"
                    className="form-control"
                    value={formData.order_index}
                    onChange={(e) => setFormData({ ...formData, order_index: parseInt(e.target.value) })}
                    required
                    min="1"
                  />
                </div>
              </div>

              <div className="modal-footer">
                <button type="button" className="btn btn-secondary" onClick={handleCloseModal}>
                  Annuler
                </button>
                <button type="submit" className="btn btn-primary">
                  {editingExercice ? 'Mettre à jour' : 'Créer'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default ExerciceManager;
