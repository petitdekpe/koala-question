<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/index.html.twig */
class __TwigTemplate_aa9c83daa038ba5e59b5c0390a29f9e5 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Administration - Questions Quotidiennes";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 6
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
<style>
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .admin-info {
        color: #764ba2;
        font-weight: bold;
    }

    .logout-btn {
        background: linear-gradient(45deg, #f44336 0%, #d32f2f 100%);
        padding: 10px 20px;
        font-size: 0.9rem;
    }

    .admin-section {
        margin-top: 30px;
    }

    .admin-section h2 {
        color: #764ba2;
        margin-bottom: 20px;
        font-size: 1.8rem;
    }

    .controls {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin: 30px 0;
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: left;
    }

    .input-group label {
        font-weight: bold;
        color: #764ba2;
        font-size: 1.1rem;
    }

    .input-group input, 
    .input-group textarea, 
    .input-group select {
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .input-group input:focus, 
    .input-group textarea:focus, 
    .input-group select:focus {
        outline: none;
        border-color: #764ba2;
        box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.1);
    }

    .input-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .question-list {
        max-height: 400px;
        overflow-y: auto;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin: 20px 0;
        text-align: left;
    }

    .question-item {
        background: white;
        padding: 15px;
        margin: 10px 0;
        border-radius: 8px;
        border-left: 4px solid #764ba2;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .question-date {
        font-weight: bold;
        color: #764ba2;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .question-content {
        margin: 10px 0;
    }

    .question-actions {
        margin-top: 10px;
    }

    .btn-delete {
        background: linear-gradient(45deg, #f44336 0%, #d32f2f 100%);
        padding: 5px 15px;
        font-size: 0.9rem;
    }

    .stats-section {
        background: rgba(118, 75, 162, 0.1);
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
        text-align: left;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .stat-item {
        background: white;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #764ba2;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #666;
    }

    .password-section {
        background: rgba(255, 193, 7, 0.1);
        border: 2px solid #ffc107;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
    }

    .password-section h3 {
        color: #856404;
        margin-bottom: 15px;
    }

    .hidden {
        display: none;
    }

    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .error-alert {
        background: #f44336;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
    }

    .success-alert {
        background: #4CAF50;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        }
    }
</style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 209
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 210
        yield "<div class=\"container\">
    <div class=\"admin-header\">
        <div>
            <div class=\"emoji-header\">⚙️ 📝 ⚙️</div>
            <h1>Administration</h1>
        </div>
        <div style=\"text-align: right;\">
            <div class=\"admin-info\">Connecté en tant que: ";
        // line 217
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 217, $this->source); })()), "user", [], "any", false, false, false, 217), "username", [], "any", false, false, false, 217), "html", null, true);
        yield "</div>
            <a href=\"";
        // line 218
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\" class=\"btn logout-btn\" style=\"margin-top: 10px;\">🚪 Déconnexion</a>
        </div>
    </div>

    <div class=\"button-group\" style=\"margin-bottom: 20px;\">
        <a href=\"";
        // line 223
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_question_index");
        yield "\" class=\"btn\">🏠 Retour aux questions</a>
    </div>

    <div id=\"alerts\"></div>

    <!-- Statistiques du jour -->
    <div class=\"stats-section\">
        <h3>📊 Statistiques d'aujourd'hui</h3>
        <div class=\"stats-grid\" id=\"statsGrid\">
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"totalAnswers\">-</div>
                <div class=\"stat-label\">Réponses totales</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"correctAnswers\">-</div>
                <div class=\"stat-label\">Bonnes réponses</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"successRate\">-</div>
                <div class=\"stat-label\">Taux de réussite</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"avgAttempts\">-</div>
                <div class=\"stat-label\">Tentatives moyennes</div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'ajout de question -->
    <div class=\"admin-section\">
        <h2>Ajouter une nouvelle question</h2>
        
        <form id=\"questionForm\">
            <div class=\"controls\">
                <div class=\"input-group\">
                    <label for=\"questionDate\">Date de la question :</label>
                    <input type=\"date\" id=\"questionDate\" required>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"questionText\">Question :</label>
                    <textarea id=\"questionText\" placeholder=\"Écris ta question ici...\" required></textarea>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"correctAnswer\">Réponse correcte :</label>
                    <input type=\"text\" id=\"correctAnswer\" placeholder=\"La bonne réponse\" required>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"successType\">Type de message de succès :</label>
                    <select id=\"successType\" required>
                        <option value=\"text\">Texte</option>
                        <option value=\"audio\">Audio</option>
                        <option value=\"video\">Vidéo</option>
                    </select>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"successContent\">Contenu du message de succès :</label>
                    <textarea id=\"successContent\" placeholder=\"Message de félicitations ou URL du fichier média\" required></textarea>
                </div>
                
                <div class=\"button-group\">
                    <button type=\"submit\" id=\"addQuestionBtn\">💾 Ajouter la question</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Liste des questions -->
    <div class=\"admin-section\">
        <h2>Questions existantes</h2>
        <div class=\"question-list\" id=\"questionList\">
            <p style=\"text-align: center; color: #999;\">Chargement...</p>
        </div>
    </div>

    <!-- Section changement de mot de passe -->
    <div class=\"password-section\" id=\"passwordSection\">
        <h3>🔑 Changer le mot de passe</h3>
        <form id=\"passwordForm\">
            <div class=\"controls\">
                <div class=\"input-group\">
                    <label for=\"currentPassword\">Mot de passe actuel :</label>
                    <input type=\"password\" id=\"currentPassword\" required>
                </div>
                <div class=\"input-group\">
                    <label for=\"newPassword\">Nouveau mot de passe :</label>
                    <input type=\"password\" id=\"newPassword\" required minlength=\"6\">
                </div>
                <div class=\"button-group\">
                    <button type=\"submit\" id=\"changePasswordBtn\">🔄 Changer le mot de passe</button>
                </div>
            </div>
        </form>
    </div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 323
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 324
        yield "<script>
    // Configuration
    const alertsContainer = document.getElementById('alerts');

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadQuestions();
        loadTodayStats();
        setupForms();
        
        // Définir la date d'aujourd'hui par défaut
        document.getElementById('questionDate').value = new Date().toISOString().split('T')[0];
    });

    // Affichage des alertes
    function showAlert(message, type = 'error') {
        const alertClass = type === 'success' ? 'success-alert' : 'error-alert';
        alertsContainer.innerHTML = `<div class=\"\${alertClass}\">\${message}</div>`;
        setTimeout(() => {
            alertsContainer.innerHTML = '';
        }, 5000);
    }

    // Configuration des formulaires
    function setupForms() {
        document.getElementById('questionForm').addEventListener('submit', handleAddQuestion);
        document.getElementById('passwordForm').addEventListener('submit', handleChangePassword);
    }

    // Charger les statistiques d'aujourd'hui
    async function loadTodayStats() {
        try {
            const response = await fetch('/api/stats/today');
            const stats = await response.json();

            document.getElementById('totalAnswers').textContent = stats.total_answers || 0;
            document.getElementById('correctAnswers').textContent = stats.correct_answers || 0;
            document.getElementById('successRate').textContent = (stats.success_rate || 0) + '%';
            document.getElementById('avgAttempts').textContent = stats.avg_attempts || 0;
        } catch (error) {
            console.error('Erreur lors du chargement des statistiques:', error);
        }
    }

    // Charger les questions
    async function loadQuestions() {
        try {
            const response = await fetch('/admin/api/questions', {
                credentials: 'same-origin'
            });
            
            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Erreur \${response.status}: \${errorText}`);
            }
            
            const questions = await response.json();
            displayQuestions(questions);
        } catch (error) {
            console.error('Erreur de chargement:', error);
            showAlert('Erreur lors du chargement des questions: ' + error.message);
        }
    }

    // Afficher les questions
    function displayQuestions(questions) {
        const listContainer = document.getElementById('questionList');
        
        if (questions.length === 0) {
            listContainer.innerHTML = '<p style=\"text-align: center; color: #999;\">Aucune question pour le moment.</p>';
            return;
        }

        let html = '';
        questions.forEach(q => {
            const formattedDate = new Date(q.date + 'T00:00:00').toLocaleDateString('fr-FR', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            html += `
                <div class=\"question-item\">
                    <div class=\"question-date\">\${formattedDate}</div>
                    <div class=\"question-content\">
                        <div><strong>Q:</strong> \${q.question}</div>
                        <div><strong>R:</strong> \${q.answer}</div>
                        <div><strong>Succès:</strong> \${q.success_type} - \${q.success_content.substring(0, 50)}\${q.success_content.length > 50 ? '...' : ''}</div>
                    </div>
                    <div class=\"question-actions\">
                        <button onclick=\"deleteQuestion(\${q.id})\" class=\"btn btn-delete\">🗑️ Supprimer</button>
                    </div>
                </div>
            `;
        });

        listContainer.innerHTML = html;
    }

    // Ajouter une question
    async function handleAddQuestion(event) {
        event.preventDefault();
        
        const formData = {
            date: document.getElementById('questionDate').value,
            question: document.getElementById('questionText').value.trim(),
            answer: document.getElementById('correctAnswer').value.trim(),
            successType: document.getElementById('successType').value,
            successContent: document.getElementById('successContent').value.trim()
        };

        const btn = document.getElementById('addQuestionBtn');
        btn.disabled = true;
        btn.textContent = '💾 Ajout en cours...';

        try {
            const response = await fetch('/admin/api/questions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData),
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors de l\\'ajout');
            }

            showAlert('Question ajoutée avec succès !', 'success');
            document.getElementById('questionForm').reset();
            document.getElementById('questionDate').value = new Date().toISOString().split('T')[0];
            loadQuestions();

        } catch (error) {
            showAlert(error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = '💾 Ajouter la question';
        }
    }

    // Supprimer une question
    async function deleteQuestion(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette question ?')) {
            return;
        }

        try {
            const response = await fetch(`/admin/api/questions/\${id}`, {
                method: 'DELETE',
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors de la suppression');
            }

            showAlert('Question supprimée avec succès !', 'success');
            loadQuestions();

        } catch (error) {
            showAlert(error.message);
        }
    }

    // Changer le mot de passe
    async function handleChangePassword(event) {
        event.preventDefault();
        
        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;

        if (newPassword.length < 6) {
            showAlert('Le nouveau mot de passe doit contenir au moins 6 caractères');
            return;
        }

        const btn = document.getElementById('changePasswordBtn');
        btn.disabled = true;
        btn.textContent = '🔄 Modification...';

        try {
            const response = await fetch('/admin/api/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    currentPassword: currentPassword,
                    newPassword: newPassword
                }),
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors du changement de mot de passe');
            }

            showAlert('Mot de passe changé avec succès !', 'success');
            document.getElementById('passwordForm').reset();

        } catch (error) {
            showAlert(error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = '🔄 Changer le mot de passe';
        }
    }
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  472 => 324,  459 => 323,  349 => 223,  341 => 218,  337 => 217,  328 => 210,  315 => 209,  102 => 6,  89 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Administration - Questions Quotidiennes{% endblock %}

{% block stylesheets %}
{{ parent() }}
<style>
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .admin-info {
        color: #764ba2;
        font-weight: bold;
    }

    .logout-btn {
        background: linear-gradient(45deg, #f44336 0%, #d32f2f 100%);
        padding: 10px 20px;
        font-size: 0.9rem;
    }

    .admin-section {
        margin-top: 30px;
    }

    .admin-section h2 {
        color: #764ba2;
        margin-bottom: 20px;
        font-size: 1.8rem;
    }

    .controls {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin: 30px 0;
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: left;
    }

    .input-group label {
        font-weight: bold;
        color: #764ba2;
        font-size: 1.1rem;
    }

    .input-group input, 
    .input-group textarea, 
    .input-group select {
        padding: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .input-group input:focus, 
    .input-group textarea:focus, 
    .input-group select:focus {
        outline: none;
        border-color: #764ba2;
        box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.1);
    }

    .input-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .question-list {
        max-height: 400px;
        overflow-y: auto;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin: 20px 0;
        text-align: left;
    }

    .question-item {
        background: white;
        padding: 15px;
        margin: 10px 0;
        border-radius: 8px;
        border-left: 4px solid #764ba2;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .question-date {
        font-weight: bold;
        color: #764ba2;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .question-content {
        margin: 10px 0;
    }

    .question-actions {
        margin-top: 10px;
    }

    .btn-delete {
        background: linear-gradient(45deg, #f44336 0%, #d32f2f 100%);
        padding: 5px 15px;
        font-size: 0.9rem;
    }

    .stats-section {
        background: rgba(118, 75, 162, 0.1);
        padding: 20px;
        border-radius: 10px;
        margin: 20px 0;
        text-align: left;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .stat-item {
        background: white;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #764ba2;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #666;
    }

    .password-section {
        background: rgba(255, 193, 7, 0.1);
        border: 2px solid #ffc107;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
    }

    .password-section h3 {
        color: #856404;
        margin-bottom: 15px;
    }

    .hidden {
        display: none;
    }

    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .error-alert {
        background: #f44336;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
    }

    .success-alert {
        background: #4CAF50;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        margin: 10px 0;
        text-align: center;
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        }
    }
</style>
{% endblock %}

{% block body %}
<div class=\"container\">
    <div class=\"admin-header\">
        <div>
            <div class=\"emoji-header\">⚙️ 📝 ⚙️</div>
            <h1>Administration</h1>
        </div>
        <div style=\"text-align: right;\">
            <div class=\"admin-info\">Connecté en tant que: {{ app.user.username }}</div>
            <a href=\"{{ path('app_logout') }}\" class=\"btn logout-btn\" style=\"margin-top: 10px;\">🚪 Déconnexion</a>
        </div>
    </div>

    <div class=\"button-group\" style=\"margin-bottom: 20px;\">
        <a href=\"{{ path('app_question_index') }}\" class=\"btn\">🏠 Retour aux questions</a>
    </div>

    <div id=\"alerts\"></div>

    <!-- Statistiques du jour -->
    <div class=\"stats-section\">
        <h3>📊 Statistiques d'aujourd'hui</h3>
        <div class=\"stats-grid\" id=\"statsGrid\">
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"totalAnswers\">-</div>
                <div class=\"stat-label\">Réponses totales</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"correctAnswers\">-</div>
                <div class=\"stat-label\">Bonnes réponses</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"successRate\">-</div>
                <div class=\"stat-label\">Taux de réussite</div>
            </div>
            <div class=\"stat-item\">
                <div class=\"stat-value\" id=\"avgAttempts\">-</div>
                <div class=\"stat-label\">Tentatives moyennes</div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'ajout de question -->
    <div class=\"admin-section\">
        <h2>Ajouter une nouvelle question</h2>
        
        <form id=\"questionForm\">
            <div class=\"controls\">
                <div class=\"input-group\">
                    <label for=\"questionDate\">Date de la question :</label>
                    <input type=\"date\" id=\"questionDate\" required>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"questionText\">Question :</label>
                    <textarea id=\"questionText\" placeholder=\"Écris ta question ici...\" required></textarea>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"correctAnswer\">Réponse correcte :</label>
                    <input type=\"text\" id=\"correctAnswer\" placeholder=\"La bonne réponse\" required>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"successType\">Type de message de succès :</label>
                    <select id=\"successType\" required>
                        <option value=\"text\">Texte</option>
                        <option value=\"audio\">Audio</option>
                        <option value=\"video\">Vidéo</option>
                    </select>
                </div>
                
                <div class=\"input-group\">
                    <label for=\"successContent\">Contenu du message de succès :</label>
                    <textarea id=\"successContent\" placeholder=\"Message de félicitations ou URL du fichier média\" required></textarea>
                </div>
                
                <div class=\"button-group\">
                    <button type=\"submit\" id=\"addQuestionBtn\">💾 Ajouter la question</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Liste des questions -->
    <div class=\"admin-section\">
        <h2>Questions existantes</h2>
        <div class=\"question-list\" id=\"questionList\">
            <p style=\"text-align: center; color: #999;\">Chargement...</p>
        </div>
    </div>

    <!-- Section changement de mot de passe -->
    <div class=\"password-section\" id=\"passwordSection\">
        <h3>🔑 Changer le mot de passe</h3>
        <form id=\"passwordForm\">
            <div class=\"controls\">
                <div class=\"input-group\">
                    <label for=\"currentPassword\">Mot de passe actuel :</label>
                    <input type=\"password\" id=\"currentPassword\" required>
                </div>
                <div class=\"input-group\">
                    <label for=\"newPassword\">Nouveau mot de passe :</label>
                    <input type=\"password\" id=\"newPassword\" required minlength=\"6\">
                </div>
                <div class=\"button-group\">
                    <button type=\"submit\" id=\"changePasswordBtn\">🔄 Changer le mot de passe</button>
                </div>
            </div>
        </form>
    </div>
</div>
{% endblock %}

{% block javascripts %}
<script>
    // Configuration
    const alertsContainer = document.getElementById('alerts');

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        loadQuestions();
        loadTodayStats();
        setupForms();
        
        // Définir la date d'aujourd'hui par défaut
        document.getElementById('questionDate').value = new Date().toISOString().split('T')[0];
    });

    // Affichage des alertes
    function showAlert(message, type = 'error') {
        const alertClass = type === 'success' ? 'success-alert' : 'error-alert';
        alertsContainer.innerHTML = `<div class=\"\${alertClass}\">\${message}</div>`;
        setTimeout(() => {
            alertsContainer.innerHTML = '';
        }, 5000);
    }

    // Configuration des formulaires
    function setupForms() {
        document.getElementById('questionForm').addEventListener('submit', handleAddQuestion);
        document.getElementById('passwordForm').addEventListener('submit', handleChangePassword);
    }

    // Charger les statistiques d'aujourd'hui
    async function loadTodayStats() {
        try {
            const response = await fetch('/api/stats/today');
            const stats = await response.json();

            document.getElementById('totalAnswers').textContent = stats.total_answers || 0;
            document.getElementById('correctAnswers').textContent = stats.correct_answers || 0;
            document.getElementById('successRate').textContent = (stats.success_rate || 0) + '%';
            document.getElementById('avgAttempts').textContent = stats.avg_attempts || 0;
        } catch (error) {
            console.error('Erreur lors du chargement des statistiques:', error);
        }
    }

    // Charger les questions
    async function loadQuestions() {
        try {
            const response = await fetch('/admin/api/questions', {
                credentials: 'same-origin'
            });
            
            if (!response.ok) {
                const errorText = await response.text();
                throw new Error(`Erreur \${response.status}: \${errorText}`);
            }
            
            const questions = await response.json();
            displayQuestions(questions);
        } catch (error) {
            console.error('Erreur de chargement:', error);
            showAlert('Erreur lors du chargement des questions: ' + error.message);
        }
    }

    // Afficher les questions
    function displayQuestions(questions) {
        const listContainer = document.getElementById('questionList');
        
        if (questions.length === 0) {
            listContainer.innerHTML = '<p style=\"text-align: center; color: #999;\">Aucune question pour le moment.</p>';
            return;
        }

        let html = '';
        questions.forEach(q => {
            const formattedDate = new Date(q.date + 'T00:00:00').toLocaleDateString('fr-FR', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            html += `
                <div class=\"question-item\">
                    <div class=\"question-date\">\${formattedDate}</div>
                    <div class=\"question-content\">
                        <div><strong>Q:</strong> \${q.question}</div>
                        <div><strong>R:</strong> \${q.answer}</div>
                        <div><strong>Succès:</strong> \${q.success_type} - \${q.success_content.substring(0, 50)}\${q.success_content.length > 50 ? '...' : ''}</div>
                    </div>
                    <div class=\"question-actions\">
                        <button onclick=\"deleteQuestion(\${q.id})\" class=\"btn btn-delete\">🗑️ Supprimer</button>
                    </div>
                </div>
            `;
        });

        listContainer.innerHTML = html;
    }

    // Ajouter une question
    async function handleAddQuestion(event) {
        event.preventDefault();
        
        const formData = {
            date: document.getElementById('questionDate').value,
            question: document.getElementById('questionText').value.trim(),
            answer: document.getElementById('correctAnswer').value.trim(),
            successType: document.getElementById('successType').value,
            successContent: document.getElementById('successContent').value.trim()
        };

        const btn = document.getElementById('addQuestionBtn');
        btn.disabled = true;
        btn.textContent = '💾 Ajout en cours...';

        try {
            const response = await fetch('/admin/api/questions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData),
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors de l\\'ajout');
            }

            showAlert('Question ajoutée avec succès !', 'success');
            document.getElementById('questionForm').reset();
            document.getElementById('questionDate').value = new Date().toISOString().split('T')[0];
            loadQuestions();

        } catch (error) {
            showAlert(error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = '💾 Ajouter la question';
        }
    }

    // Supprimer une question
    async function deleteQuestion(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette question ?')) {
            return;
        }

        try {
            const response = await fetch(`/admin/api/questions/\${id}`, {
                method: 'DELETE',
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors de la suppression');
            }

            showAlert('Question supprimée avec succès !', 'success');
            loadQuestions();

        } catch (error) {
            showAlert(error.message);
        }
    }

    // Changer le mot de passe
    async function handleChangePassword(event) {
        event.preventDefault();
        
        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword = document.getElementById('newPassword').value;

        if (newPassword.length < 6) {
            showAlert('Le nouveau mot de passe doit contenir au moins 6 caractères');
            return;
        }

        const btn = document.getElementById('changePasswordBtn');
        btn.disabled = true;
        btn.textContent = '🔄 Modification...';

        try {
            const response = await fetch('/admin/api/change-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    currentPassword: currentPassword,
                    newPassword: newPassword
                }),
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Erreur lors du changement de mot de passe');
            }

            showAlert('Mot de passe changé avec succès !', 'success');
            document.getElementById('passwordForm').reset();

        } catch (error) {
            showAlert(error.message);
        } finally {
            btn.disabled = false;
            btn.textContent = '🔄 Changer le mot de passe';
        }
    }
</script>
{% endblock %}", "admin/index.html.twig", "C:\\Users\\flora\\koala\\templates\\admin\\index.html.twig");
    }
}
