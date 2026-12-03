// Configuración de Cucumber.js (.cjs porque el proyecto Laravel usa "type": "module").
// Los pasos aún no están implementados: los escenarios aparecen como "undefined".
module.exports = {
  default: {
    paths: ['features/**/*.feature'],
    require: ['features/step_definitions/**/*.js'],
    language: 'es'
  }
};
