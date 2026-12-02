jQuery(document).ready(async function () {
  async function credentialsValidation() {
    let apiKey = document.getElementById('api-key')?.value
    let apiUrl = document.getElementById('api-url')?.value

    let response;
    if (apiKey && apiUrl) {
      try {
        response = await fetch(apiUrl + '/api/v1/lockers-data', {
          headers: {
            'Authorization': 'Bearer ' + apiKey
          }
        });
        if (response.ok) {
          document.getElementById('credentials-validation-span').innerHTML = '&#9745;'
        } else {
          document.getElementById('credentials-validation-span').innerHTML = '&#10005;'
          throw new Error(
            `API returned HTTP ${response.status}: ${response.statusText}`
          );
        }
      } catch (error) {
        console.log(error.message)
        document.getElementById('credentials-validation-span').innerHTML = '&#10005;'
      }
    }
  }

  await credentialsValidation()

  jQuery('#api-key, #api-url').on('change', async function () {
    await credentialsValidation()
  })
})