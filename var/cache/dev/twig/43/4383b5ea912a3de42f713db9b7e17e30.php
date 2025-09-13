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

/* question/index.html.twig */
class __TwigTemplate_0738027e5e9456769e24eb66d2f5f4ab extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "question/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "question/index.html.twig"));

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

        yield "Questions Quotidiennes 🤔";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_index");
        yield "\" class=\"toggle-admin\">⚙️ Admin</a>

<div class=\"container\">
    <div class=\"emoji-header\">🤔 ❓ 🤔</div>
    <h1>Questions Quotidiennes</h1>
    
    <div class=\"date-info\" id=\"dateInfo\"></div>
    
    <div class=\"question-display\" id=\"questionDisplay\">
        Clique sur \"Question du jour\" pour voir la question d'aujourd'hui ✨
    </div>
    
    <div class=\"answer-section\" id=\"answerSection\" style=\"display: none;\">
        <input type=\"text\" class=\"answer-input\" id=\"answerInput\" placeholder=\"Écris ta réponse ici...\">
        <div class=\"attempts-info\" id=\"attemptsInfo\"></div>
        <div class=\"button-group\">
            <button onclick=\"submitAnswer()\" id=\"submitBtn\">✅ Valider la réponse</button>
            <button onclick=\"resetQuestion()\" id=\"resetBtn\">🔄 Nouvelle tentative</button>
        </div>
    </div>
    
    <div class=\"button-group\" id=\"mainButtons\">
        <button onclick=\"showTodayQuestion()\">❓ Question du jour</button>
    </div>
    
    <div class=\"result-display\" id=\"resultDisplay\" style=\"display: none;\"></div>
</div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 35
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

        // line 36
        yield "<script>
    let currentQuestion = null;
    let attemptsLeft = 3;

    // Initialiser l'application
    function init() {
        updateDateInfo();
        
        // Ajouter l'écouteur pour la touche Entrée
        document.addEventListener('keypress', function(event) {
            if (event.key === 'Enter' && document.getElementById('answerSection').style.display !== 'none') {
                submitAnswer();
            }
        });
    }

    // Mettre à jour l'affichage de la date
    function updateDateInfo() {
        const today = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        document.getElementById('dateInfo').textContent = 
            `Aujourd'hui, nous sommes le \${today.toLocaleDateString('fr-FR', options)}`;
    }

    // Afficher la question du jour
    async function showTodayQuestion() {
        const display = document.getElementById('questionDisplay');
        const answerSection = document.getElementById('answerSection');
        const mainButtons = document.getElementById('mainButtons');
        const resultDisplay = document.getElementById('resultDisplay');
        
        try {
            // Vérifier si l'utilisateur a déjà répondu
            const answeredResponse = await fetch('/api/question/answered');
            const answeredResult = await answeredResponse.json();
            
            if (answeredResult.hasAnswered) {
                const message = answeredResult.isCorrect 
                    ? \"Tu as déjà trouvé la bonne réponse aujourd'hui ! 😊\" 
                    : \"Tu as déjà utilisé tes 3 tentatives aujourd'hui ! 😔\";
                display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">\${message}<br><br>Reviens demain pour une nouvelle question.</div>`;
                answerSection.style.display = 'none';
                resultDisplay.style.display = 'none';
                return;
            }
            
            // Obtenir la question du jour
            const questionResponse = await fetch('/api/question/today');
            
            if (!questionResponse.ok) {
                const error = await questionResponse.json();
                throw new Error(error.error || 'Erreur réseau');
            }
            
            const questionResult = await questionResponse.json();
            
            currentQuestion = questionResult;
            attemptsLeft = 3 - (answeredResult.attempts || 0);
            
            display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">\${questionResult.question}</div>`;
            answerSection.style.display = 'block';
            mainButtons.style.display = 'none';
            resultDisplay.style.display = 'none';
            
            updateAttemptsDisplay();
            document.getElementById('answerInput').value = '';
            document.getElementById('answerInput').focus();
            
        } catch (error) {
            display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">Aucune question pour aujourd'hui... 😔<br><br><em>Erreur: \${error.message}</em></div>`;
            answerSection.style.display = 'none';
            resultDisplay.style.display = 'none';
        }
    }

    // Mettre à jour l'affichage des tentatives
    function updateAttemptsDisplay() {
        const attemptsInfo = document.getElementById('attemptsInfo');
        attemptsInfo.textContent = `Tentatives restantes : \${attemptsLeft}`;
    }

    // Soumettre une réponse
    async function submitAnswer() {
        const userAnswer = document.getElementById('answerInput').value.trim();
        
        if (!userAnswer) {
            alert('Veuillez saisir une réponse.');
            return;
        }
        
        try {
            const response = await fetch('/api/question/answer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ answer: userAnswer })
            });
            
            const result = await response.json();
            
            if (!response.ok) {
                if (result.error === 'Vous avez déjà terminé pour aujourd\\'hui') {
                    location.reload();
                } else {
                    throw new Error(result.error || 'Erreur réseau');
                }
                return;
            }
            
            if (result.correct) {
                showSuccessMessage(result);
            } else {
                attemptsLeft = result.attemptsLeft;
                if (attemptsLeft > 0) {
                    showIncorrectMessage();
                } else {
                    await showFailureMessage();
                }
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    }

    // Afficher le message de succès
    function showSuccessMessage(result) {
        const resultDisplay = document.getElementById('resultDisplay');
        const answerSection = document.getElementById('answerSection');
        
        resultDisplay.className = 'result-display success-message';
        
        let content = '';
        if (result.successType === 'text') {
            content = result.successContent;
        } else if (result.successType === 'audio') {
            content = `
                <div>Félicitations ! Tu as trouvé la bonne réponse ! 🎉</div>
                <div class=\"media-content\">
                    <audio controls>
                        <source src=\"\${result.successContent}\" type=\"audio/mpeg\">
                        Votre navigateur ne supporte pas l'audio.
                    </audio>
                </div>
            `;
        } else if (result.successType === 'video') {
            content = `
                <div>Félicitations ! Tu as trouvé la bonne réponse ! 🎉</div>
                <div class=\"media-content\">
                    <video controls>
                        <source src=\"\${result.successContent}\" type=\"video/mp4\">
                        Votre navigateur ne supporte pas la vidéo.
                    </video>
                </div>
            `;
        }
        
        resultDisplay.innerHTML = content;
        resultDisplay.style.display = 'block';
        answerSection.style.display = 'none';
    }

    // Afficher le message de réponse incorrecte
    function showIncorrectMessage() {
        const resultDisplay = document.getElementById('resultDisplay');
        resultDisplay.className = 'result-display error-message';
        resultDisplay.innerHTML = `Réponse incorrecte ! Il te reste \${attemptsLeft} tentative\${attemptsLeft > 1 ? 's' : ''}. 😔`;
        resultDisplay.style.display = 'block';
        
        updateAttemptsDisplay();
        document.getElementById('answerInput').value = '';
        document.getElementById('answerInput').focus();
    }

    // Afficher le message d'échec final
    async function showFailureMessage() {
        try {
            const response = await fetch('/api/question/finished', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            
            const result = await response.json();
            
            const resultDisplay = document.getElementById('resultDisplay');
            const answerSection = document.getElementById('answerSection');
            
            resultDisplay.className = 'result-display error-message';
            resultDisplay.innerHTML = `
                Dommage ! Tu as épuisé tes 3 tentatives. 😞<br>
                La bonne réponse était : <strong>\${result.correctAnswer}</strong><br>
                Reviens demain pour une nouvelle question !
            `;
            resultDisplay.style.display = 'block';
            answerSection.style.display = 'none';
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    }

    // Réinitialiser pour une nouvelle tentative
    function resetQuestion() {
        if (attemptsLeft > 0) {
            document.getElementById('answerInput').value = '';
            document.getElementById('resultDisplay').style.display = 'none';
            document.getElementById('answerInput').focus();
        }
    }

    // Initialiser l'application au chargement de la page
    window.onload = init;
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
        return "question/index.html.twig";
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
        return array (  154 => 36,  141 => 35,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Questions Quotidiennes 🤔{% endblock %}

{% block body %}
<a href=\"{{ path('app_admin_index') }}\" class=\"toggle-admin\">⚙️ Admin</a>

<div class=\"container\">
    <div class=\"emoji-header\">🤔 ❓ 🤔</div>
    <h1>Questions Quotidiennes</h1>
    
    <div class=\"date-info\" id=\"dateInfo\"></div>
    
    <div class=\"question-display\" id=\"questionDisplay\">
        Clique sur \"Question du jour\" pour voir la question d'aujourd'hui ✨
    </div>
    
    <div class=\"answer-section\" id=\"answerSection\" style=\"display: none;\">
        <input type=\"text\" class=\"answer-input\" id=\"answerInput\" placeholder=\"Écris ta réponse ici...\">
        <div class=\"attempts-info\" id=\"attemptsInfo\"></div>
        <div class=\"button-group\">
            <button onclick=\"submitAnswer()\" id=\"submitBtn\">✅ Valider la réponse</button>
            <button onclick=\"resetQuestion()\" id=\"resetBtn\">🔄 Nouvelle tentative</button>
        </div>
    </div>
    
    <div class=\"button-group\" id=\"mainButtons\">
        <button onclick=\"showTodayQuestion()\">❓ Question du jour</button>
    </div>
    
    <div class=\"result-display\" id=\"resultDisplay\" style=\"display: none;\"></div>
</div>
{% endblock %}

{% block javascripts %}
<script>
    let currentQuestion = null;
    let attemptsLeft = 3;

    // Initialiser l'application
    function init() {
        updateDateInfo();
        
        // Ajouter l'écouteur pour la touche Entrée
        document.addEventListener('keypress', function(event) {
            if (event.key === 'Enter' && document.getElementById('answerSection').style.display !== 'none') {
                submitAnswer();
            }
        });
    }

    // Mettre à jour l'affichage de la date
    function updateDateInfo() {
        const today = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        document.getElementById('dateInfo').textContent = 
            `Aujourd'hui, nous sommes le \${today.toLocaleDateString('fr-FR', options)}`;
    }

    // Afficher la question du jour
    async function showTodayQuestion() {
        const display = document.getElementById('questionDisplay');
        const answerSection = document.getElementById('answerSection');
        const mainButtons = document.getElementById('mainButtons');
        const resultDisplay = document.getElementById('resultDisplay');
        
        try {
            // Vérifier si l'utilisateur a déjà répondu
            const answeredResponse = await fetch('/api/question/answered');
            const answeredResult = await answeredResponse.json();
            
            if (answeredResult.hasAnswered) {
                const message = answeredResult.isCorrect 
                    ? \"Tu as déjà trouvé la bonne réponse aujourd'hui ! 😊\" 
                    : \"Tu as déjà utilisé tes 3 tentatives aujourd'hui ! 😔\";
                display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">\${message}<br><br>Reviens demain pour une nouvelle question.</div>`;
                answerSection.style.display = 'none';
                resultDisplay.style.display = 'none';
                return;
            }
            
            // Obtenir la question du jour
            const questionResponse = await fetch('/api/question/today');
            
            if (!questionResponse.ok) {
                const error = await questionResponse.json();
                throw new Error(error.error || 'Erreur réseau');
            }
            
            const questionResult = await questionResponse.json();
            
            currentQuestion = questionResult;
            attemptsLeft = 3 - (answeredResult.attempts || 0);
            
            display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">\${questionResult.question}</div>`;
            answerSection.style.display = 'block';
            mainButtons.style.display = 'none';
            resultDisplay.style.display = 'none';
            
            updateAttemptsDisplay();
            document.getElementById('answerInput').value = '';
            document.getElementById('answerInput').focus();
            
        } catch (error) {
            display.innerHTML = `<div style=\"animation: fadeIn 0.8s ease-out;\">Aucune question pour aujourd'hui... 😔<br><br><em>Erreur: \${error.message}</em></div>`;
            answerSection.style.display = 'none';
            resultDisplay.style.display = 'none';
        }
    }

    // Mettre à jour l'affichage des tentatives
    function updateAttemptsDisplay() {
        const attemptsInfo = document.getElementById('attemptsInfo');
        attemptsInfo.textContent = `Tentatives restantes : \${attemptsLeft}`;
    }

    // Soumettre une réponse
    async function submitAnswer() {
        const userAnswer = document.getElementById('answerInput').value.trim();
        
        if (!userAnswer) {
            alert('Veuillez saisir une réponse.');
            return;
        }
        
        try {
            const response = await fetch('/api/question/answer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ answer: userAnswer })
            });
            
            const result = await response.json();
            
            if (!response.ok) {
                if (result.error === 'Vous avez déjà terminé pour aujourd\\'hui') {
                    location.reload();
                } else {
                    throw new Error(result.error || 'Erreur réseau');
                }
                return;
            }
            
            if (result.correct) {
                showSuccessMessage(result);
            } else {
                attemptsLeft = result.attemptsLeft;
                if (attemptsLeft > 0) {
                    showIncorrectMessage();
                } else {
                    await showFailureMessage();
                }
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    }

    // Afficher le message de succès
    function showSuccessMessage(result) {
        const resultDisplay = document.getElementById('resultDisplay');
        const answerSection = document.getElementById('answerSection');
        
        resultDisplay.className = 'result-display success-message';
        
        let content = '';
        if (result.successType === 'text') {
            content = result.successContent;
        } else if (result.successType === 'audio') {
            content = `
                <div>Félicitations ! Tu as trouvé la bonne réponse ! 🎉</div>
                <div class=\"media-content\">
                    <audio controls>
                        <source src=\"\${result.successContent}\" type=\"audio/mpeg\">
                        Votre navigateur ne supporte pas l'audio.
                    </audio>
                </div>
            `;
        } else if (result.successType === 'video') {
            content = `
                <div>Félicitations ! Tu as trouvé la bonne réponse ! 🎉</div>
                <div class=\"media-content\">
                    <video controls>
                        <source src=\"\${result.successContent}\" type=\"video/mp4\">
                        Votre navigateur ne supporte pas la vidéo.
                    </video>
                </div>
            `;
        }
        
        resultDisplay.innerHTML = content;
        resultDisplay.style.display = 'block';
        answerSection.style.display = 'none';
    }

    // Afficher le message de réponse incorrecte
    function showIncorrectMessage() {
        const resultDisplay = document.getElementById('resultDisplay');
        resultDisplay.className = 'result-display error-message';
        resultDisplay.innerHTML = `Réponse incorrecte ! Il te reste \${attemptsLeft} tentative\${attemptsLeft > 1 ? 's' : ''}. 😔`;
        resultDisplay.style.display = 'block';
        
        updateAttemptsDisplay();
        document.getElementById('answerInput').value = '';
        document.getElementById('answerInput').focus();
    }

    // Afficher le message d'échec final
    async function showFailureMessage() {
        try {
            const response = await fetch('/api/question/finished', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            
            const result = await response.json();
            
            const resultDisplay = document.getElementById('resultDisplay');
            const answerSection = document.getElementById('answerSection');
            
            resultDisplay.className = 'result-display error-message';
            resultDisplay.innerHTML = `
                Dommage ! Tu as épuisé tes 3 tentatives. 😞<br>
                La bonne réponse était : <strong>\${result.correctAnswer}</strong><br>
                Reviens demain pour une nouvelle question !
            `;
            resultDisplay.style.display = 'block';
            answerSection.style.display = 'none';
        } catch (error) {
            alert('Erreur: ' + error.message);
        }
    }

    // Réinitialiser pour une nouvelle tentative
    function resetQuestion() {
        if (attemptsLeft > 0) {
            document.getElementById('answerInput').value = '';
            document.getElementById('resultDisplay').style.display = 'none';
            document.getElementById('answerInput').focus();
        }
    }

    // Initialiser l'application au chargement de la page
    window.onload = init;
</script>
{% endblock %}", "question/index.html.twig", "C:\\Users\\flora\\koala\\templates\\question\\index.html.twig");
    }
}
