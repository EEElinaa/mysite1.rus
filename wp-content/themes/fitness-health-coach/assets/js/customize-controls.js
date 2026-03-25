( function( api ) {

	// Extends our custom "fitness-health-coach" section.
	api.sectionConstructor['fitness-health-coach'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );