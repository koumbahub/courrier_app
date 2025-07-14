/**
 * Gestionnaire de notifications en temps réel
 */
class NotificationManager {
    constructor() {
        this.echo = null;
        this.notifications = [];
        this.notificationCount = 0;
        this.apiBaseUrl = '/notifications/api';
        this.init();
    }

    /**
     * Initialiser Echo et les listeners
     */
    init() {
        // Initialiser Laravel Echo
        if (typeof Echo !== 'undefined') {
            this.echo = Echo;
            this.setupListeners();
        }
        
        // Charger les notifications existantes
        this.loadNotifications();
        
        // Mettre à jour le compteur toutes les 30 secondes
        setInterval(() => {
            this.updateNotificationCount();
        }, 30000);
    }

    /**
     * Configurer les listeners d'événements
     */
    setupListeners() {
        // Écouter les événements de courriers
        this.echo.channel('courriers')
            .listen('courrier.created', (e) => {
                this.handleCourrierCreated(e);
            })
            .listen('courrier.updated', (e) => {
                this.handleCourrierUpdated(e);
            })
            .listen('courrier.assigned', (e) => {
                this.handleCourrierAssigned(e);
            });

        // Écouter les notifications privées
        if (window.currentUser) {
            this.echo.private(`notifications.${window.currentUser.id}`)
                .listen('notification.received', (e) => {
                    this.handleNotification(e);
                });
        }
    }

    /**
     * Charger les notifications depuis l'API
     */
    async loadNotifications() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/list`);
            const data = await response.json();
            
            if (data.notifications) {
                this.notifications = data.notifications;
                this.updateNotificationList();
                this.updateNotificationCount();
            }
        } catch (error) {
            console.error('Erreur lors du chargement des notifications:', error);
        }
    }

    /**
     * Gérer la création d'un courrier
     */
    handleCourrierCreated(data) {
        const notification = {
            id: Date.now(),
            type: 'success',
            title: 'Nouveau courrier créé',
            message: data.message,
            data: data,
            timestamp: new Date(),
            read: false
        };

        this.addNotification(notification);
        this.showToast(notification);
        this.updateNotificationCount();
    }

    /**
     * Gérer la mise à jour d'un courrier
     */
    handleCourrierUpdated(data) {
        const notification = {
            id: Date.now(),
            type: 'info',
            title: 'Courrier mis à jour',
            message: data.message,
            data: data,
            timestamp: new Date(),
            read: false
        };

        this.addNotification(notification);
        this.showToast(notification);
        this.updateNotificationCount();
    }

    /**
     * Gérer l'assignation d'un courrier
     */
    handleCourrierAssigned(data) {
        const notification = {
            id: Date.now(),
            type: 'warning',
            title: 'Courrier assigné',
            message: data.message,
            data: data,
            timestamp: new Date(),
            read: false
        };

        this.addNotification(notification);
        this.showToast(notification);
        this.updateNotificationCount();
    }

    /**
     * Gérer une notification générique
     */
    handleNotification(data) {
        const notification = {
            id: Date.now(),
            type: data.type || 'info',
            title: data.title || 'Notification',
            message: data.message,
            data: data,
            timestamp: new Date(),
            read: false
        };

        this.addNotification(notification);
        this.showToast(notification);
        this.updateNotificationCount();
    }

    /**
     * Ajouter une notification à la liste
     */
    addNotification(notification) {
        this.notifications.unshift(notification);
        
        // Limiter le nombre de notifications en mémoire
        if (this.notifications.length > 50) {
            this.notifications = this.notifications.slice(0, 50);
        }

        this.saveNotifications();
        this.updateNotificationList();
    }

    /**
     * Afficher un toast de notification
     */
    showToast(notification) {
        // Créer le toast
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${this.getBootstrapColor(notification.type)} border-0`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        toast.id = `toast-${notification.id}`;

        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${notification.title}</strong><br>
                    ${notification.message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;

        // Ajouter au conteneur de toasts
        const toastContainer = document.getElementById('toast-container');
        if (toastContainer) {
            toastContainer.appendChild(toast);
        } else {
            // Créer le conteneur s'il n'existe pas
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
            container.appendChild(toast);
        }

        // Afficher le toast
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        // Supprimer le toast après affichage
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    /**
     * Obtenir la couleur Bootstrap correspondante
     */
    getBootstrapColor(type) {
        const colors = {
            'success': 'success',
            'info': 'info',
            'warning': 'warning',
            'error': 'danger',
            'danger': 'danger'
        };
        return colors[type] || 'info';
    }

    /**
     * Mettre à jour le compteur de notifications
     */
    async updateNotificationCount() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/stats`);
            const stats = await response.json();
            
            this.notificationCount = stats.unread || 0;

            // Mettre à jour l'indicateur dans la navbar
            const badge = document.getElementById('notification-badge');
            if (badge) {
                if (this.notificationCount > 0) {
                    const text = this.notificationCount === 1 ? 'non lu' : 'non lus';
                    badge.textContent = `${this.notificationCount} ${text}`;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }

            // Mettre à jour le titre de la page
            if (this.notificationCount > 0) {
                document.title = `(${this.notificationCount}) ${document.title.replace(/^\(\d+\)\s*/, '')}`;
            } else {
                document.title = document.title.replace(/^\(\d+\)\s*/, '');
            }
        } catch (error) {
            console.error('Erreur lors de la mise à jour du compteur:', error);
        }
    }

    /**
     * Mettre à jour la liste des notifications
     */
    updateNotificationList() {
        const container = document.getElementById('notifications-list');
        if (!container) return;

        const unreadNotifications = this.notifications.filter(n => !n.read);
        
        if (unreadNotifications.length === 0) {
            container.innerHTML = '<div class="text-muted text-center py-3">Aucune nouvelle notification</div>';
            return;
        }

        container.innerHTML = unreadNotifications.map(notification => `
            <div class="notification-item p-2 border-bottom" data-notification-id="${notification.id}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="fw-bold">${notification.title}</div>
                        <div class="small text-muted">${notification.message}</div>
                        <div class="small text-muted">${this.formatTime(notification.timestamp)}</div>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary mark-read" 
                                data-notification-id="${notification.id}" title="Marquer comme lu">
                            <i class="fas fa-check"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger delete-notification" 
                                data-notification-id="${notification.id}" title="Supprimer">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');

        // Ajouter les event listeners
        this.addNotificationEventListeners();
    }

    /**
     * Ajouter les event listeners pour les notifications
     */
    addNotificationEventListeners() {
        const container = document.getElementById('notifications-list');
        if (!container) return;

        // Marquer comme lu
        container.querySelectorAll('.mark-read').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const notificationId = parseInt(button.dataset.notificationId);
                this.markAsRead(notificationId);
            });
        });

        // Supprimer notification
        container.querySelectorAll('.delete-notification').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const notificationId = parseInt(button.dataset.notificationId);
                this.deleteNotification(notificationId);
            });
        });
    }

    /**
     * Marquer une notification comme lue
     */
    async markAsRead(notificationId) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/mark-read/${notificationId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Mettre à jour la notification locale
                const notification = this.notifications.find(n => n.id === notificationId);
                if (notification) {
                    notification.read = true;
                }
                
                this.updateNotificationCount();
                this.updateNotificationList();
            }
        } catch (error) {
            console.error('Erreur lors du marquage comme lu:', error);
        }
    }

    /**
     * Supprimer une notification
     */
    async deleteNotification(notificationId) {
        try {
            const response = await fetch(`${this.apiBaseUrl}/delete/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Supprimer de la liste locale
                this.notifications = this.notifications.filter(n => n.id !== notificationId);
                
                this.updateNotificationCount();
                this.updateNotificationList();
            }
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
        }
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    async markAllAsRead() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Marquer toutes les notifications locales comme lues
                this.notifications.forEach(n => n.read = true);
                
                this.updateNotificationCount();
                this.updateNotificationList();
            }
        } catch (error) {
            console.error('Erreur lors du marquage de toutes les notifications:', error);
        }
    }

    /**
     * Supprimer toutes les notifications lues
     */
    async deleteAllRead() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();
            
            if (data.success) {
                // Supprimer les notifications lues de la liste locale
                this.notifications = this.notifications.filter(n => !n.read);
                
                this.updateNotificationCount();
                this.updateNotificationList();
            }
        } catch (error) {
            console.error('Erreur lors de la suppression des notifications lues:', error);
        }
    }

    /**
     * Formater le temps
     */
    formatTime(timestamp) {
        const now = new Date();
        const diff = now - timestamp;
        
        if (diff < 60000) { // moins d'1 minute
            return 'À l\'instant';
        } else if (diff < 3600000) { // moins d'1 heure
            const minutes = Math.floor(diff / 60000);
            return `Il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;
        } else if (diff < 86400000) { // moins d'1 jour
            const hours = Math.floor(diff / 3600000);
            return `Il y a ${hours} heure${hours > 1 ? 's' : ''}`;
        } else {
            return timestamp.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    }

    /**
     * Sauvegarder les notifications dans le localStorage
     */
    saveNotifications() {
        try {
            localStorage.setItem('notifications', JSON.stringify(this.notifications));
        } catch (e) {
            console.error('Erreur lors de la sauvegarde des notifications:', e);
        }
    }

    /**
     * Charger les notifications depuis le localStorage
     */
    loadNotifications() {
        try {
            const saved = localStorage.getItem('notifications');
            if (saved) {
                this.notifications = JSON.parse(saved);
                this.updateNotificationCount();
            }
        } catch (e) {
            console.error('Erreur lors du chargement des notifications:', e);
        }
    }

    /**
     * Effacer toutes les notifications
     */
    clearNotifications() {
        this.notifications = [];
        this.saveNotifications();
        this.updateNotificationCount();
        this.updateNotificationList();
    }

    /**
     * Créer une notification de test
     */
    async createTestNotification() {
        try {
            const response = await fetch(`${this.apiBaseUrl}/create`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: 'Ceci est une notification de test',
                    type: 'info'
                })
            });

            const data = await response.json();
            
            if (data.success) {
                console.log('Notification de test créée:', data.notification);
                this.loadNotifications(); // Recharger les notifications
            }
        } catch (error) {
            console.error('Erreur lors de la création de la notification de test:', error);
        }
    }
}

// Initialiser le gestionnaire de notifications
document.addEventListener('DOMContentLoaded', function() {
    window.notificationManager = new NotificationManager();
    
    // Exposer les méthodes pour les tests
    window.testNotification = () => {
        window.notificationManager.createTestNotification();
    };
}); 