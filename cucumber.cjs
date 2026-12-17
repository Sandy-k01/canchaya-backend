// Configuración de Cucumber.js (.cjs porque el proyecto usa "type": "module").
module.exports = {
  default: {
    paths: ['features/**/*.feature'],
    import: ['features/step_definitions/**/*.mjs'],
    language: 'es'
  }
};
