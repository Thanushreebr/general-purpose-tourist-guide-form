/**
 * Google Apps Script: Auto-create a matching Google Form
 * for the General Purpose Tourist Guide Registration System.
 *
 * How to use:
 * 1. Open https://script.new in your browser (signed into your Google account).
 * 2. Paste this entire script and click Run -> createTouristGuideGoogleForm.
 * 3. Approve permissions when prompted, then check Execution Log for the Form URL.
 */
function createTouristGuideGoogleForm() {
  var form = FormApp.create('General Purpose Tourist Guide Registration');
  form.setDescription(
    'Official registration form for tourist guides. Please fill in all required details accurately.'
  );
  form.setCollectEmail(true);

  // Section 1: Personal Details
  form.addSectionHeaderItem().setTitle('Section 1: Personal Details');

  form.addTextItem()
    .setTitle('Full Name')
    .setRequired(true);

  form.addTextItem()
    .setTitle('Phone / WhatsApp Number')
    .setHelpText('Include country code, e.g., +91-9876543210')
    .setRequired(true);

  form.addDateItem()
    .setTitle('Date of Birth')
    .setRequired(true);

  form.addMultipleChoiceItem()
    .setTitle('Gender')
    .setChoiceValues(['Male', 'Female', 'Other', 'Prefer not to say'])
    .setRequired(true);

  // Section 2: Service Location
  form.addPageBreakItem().setTitle('Section 2: Service Location');

  form.addTextItem()
    .setTitle('Primary City / Town')
    .setRequired(true);

  form.addTextItem()
    .setTitle('State / Province')
    .setRequired(true);

  form.addTextItem()
    .setTitle('Country')
    .setRequired(true);

  // Section 3: Guiding Profile & Qualifications
  form.addPageBreakItem().setTitle('Section 3: Guiding Profile & Qualifications');

  form.addCheckboxItem()
    .setTitle('Languages Spoken')
    .setChoiceValues([
      'English',
      'Hindi',
      'Kannada',
      'Tamil',
      'Telugu',
      'Malayalam',
      'French',
      'Spanish',
      'German'
    ])
    .showOtherOption(true)
    .setRequired(true);

  form.addCheckboxItem()
    .setTitle('Tour Specialization')
    .setChoiceValues([
      'Heritage & Cultural Tours',
      'Eco-Tourism & Wildlife Trekking',
      'Adventure & Mountain Guiding',
      'Food & Culinary Walks',
      'Archaeological & Photography Tours',
      'City Sightseeing & Museums',
      'Religious & Pilgrimage Tours'
    ])
    .setRequired(true);

  var expValidation = FormApp.createTextValidation()
    .requireNumberBetween(0, 60)
    .build();
  form.addTextItem()
    .setTitle('Years of Experience')
    .setValidation(expValidation)
    .setRequired(true);

  var rateValidation = FormApp.createTextValidation()
    .requireNumberBetween(0, 5000)
    .build();
  form.addTextItem()
    .setTitle('Expected Daily Rate (USD)')
    .setValidation(rateValidation)
    .setRequired(true);

  form.addTextItem()
    .setTitle('Guide License / ID Number (Optional)')
    .setRequired(false);

  form.addMultipleChoiceItem()
    .setTitle('Availability')
    .setChoiceValues(['Full-Time', 'Part-Time', 'Weekends Only', 'Seasonal'])
    .setRequired(true);

  form.addParagraphTextItem()
    .setTitle('Short Bio & Guiding Experience')
    .setRequired(true);

  Logger.log('Published Form URL: ' + form.getPublishedUrl());
  Logger.log('Edit Form URL: ' + form.getEditUrl());
}
