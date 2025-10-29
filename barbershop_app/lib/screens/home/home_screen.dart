import 'package:flutter/material.dart';
import 'package:barbershop_app/api/api_service.dart';
import 'package:google_fonts/google_fonts.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  _HomeScreenState createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  late Future<Map<String, dynamic>> _homeDataFuture;

  @override
  void initState() {
    super.initState();
    _homeDataFuture = ApiService.getHomeData();
  }

  // Define consistent text styles
  final TextStyle _sectionHeaderStyle = GoogleFonts.bebasNeue(
    color: Colors.white,
    fontSize: 36,
    letterSpacing: 1.5,
  );
  final TextStyle _bodyTextStyle = GoogleFonts.montserrat(
    color: Colors.white70,
    fontSize: 14,
    height: 1.5,
  );
  final TextStyle _cardTitleStyle = GoogleFonts.montserrat(
    color: Colors.white,
    fontSize: 16,
    fontWeight: FontWeight.w600,
  );

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFF101010),
      body: FutureBuilder<Map<String, dynamic>>(
        future: _homeDataFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(
                child: CircularProgressIndicator(color: Colors.white));
          } else if (snapshot.hasError) {
            return _buildErrorWidget('Could not fetch data. Please try again.');
          } else if (!snapshot.hasData ||
              snapshot.data!['status'] != 'success') {
            return _buildErrorWidget(
                snapshot.data?['message'] ?? 'An unknown error occurred.');
          }

          final data = snapshot.data!['data'];
          final List services = data['services'];
          final List team = data['team'];

          final Map<String, List> groupedServices = {};
          for (var service in services) {
            String category = service['category_name'];
            if (!groupedServices.containsKey(category)) {
              groupedServices[category] = [];
            }
            groupedServices[category]!.add(service);
          }

          return RefreshIndicator(
            onRefresh: () async {
              setState(() {
                _homeDataFuture = ApiService.getHomeData();
              });
            },
            child: CustomScrollView(
              slivers: [
                _buildSliverAppBar(),
                SliverList(
                  delegate: SliverChildListDelegate(
                    [
                      _buildAboutUsSection(),
                      _buildSectionHeader('Our Pricing', _sectionHeaderStyle),
                      ...groupedServices.entries.map((entry) {
                        return _buildServiceCategory(entry.key, entry.value);
                      }).toList(),
                      const SizedBox(height: 20),
                      _buildSectionHeader('Gallery', _sectionHeaderStyle),
                      _buildGallerySection(),
                      _buildSectionHeader('Meet Our Team', _sectionHeaderStyle),
                      _buildTeamSection(team),
                      const SizedBox(height: 40),
                    ],
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildErrorWidget(String message) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.cloud_off, color: Colors.white70, size: 50),
            const SizedBox(height: 16),
            Text(
              message,
              textAlign: TextAlign.center,
              style: _bodyTextStyle,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSliverAppBar() {
    return SliverAppBar(
      backgroundColor: const Color(0xFF1a1a1a),
      expandedHeight: 280.0,
      floating: false,
      pinned: true,
      flexibleSpace: FlexibleSpaceBar(
        titlePadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
        centerTitle: true,
        title: Text('NT Barbershop',
            style: GoogleFonts.bebasNeue(
                fontSize: 28,
                color: Colors.white,
                fontWeight: FontWeight.bold)),
        background: Stack(
          fit: StackFit.expand,
          children: [
            Image.asset(
              'assets/images/barbershop_image_1.jpg',
              fit: BoxFit.cover,
              color: Colors.black.withOpacity(0.3),
              colorBlendMode: BlendMode.darken,
            ),
            Container(
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  begin: Alignment.topCenter,
                  end: Alignment.bottomCenter,
                  stops: const [0.0, 0.7, 1.0],
                  colors: [
                    Colors.black.withOpacity(0.4),
                    Colors.transparent,
                    const Color(0xFF101010),
                  ],
                ),
              ),
            ),
            Positioned(
              bottom: 60,
              left: 0,
              right: 0,
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 20.0),
                child: Text(
                  "WHERE STYLE MEETS PRECISION",
                  textAlign: TextAlign.center,
                  style: GoogleFonts.montserrat(
                      color: Colors.white,
                      fontSize: 18,
                      fontWeight: FontWeight.w300,
                      letterSpacing: 1.2),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildAboutUsSection() {
    return Container(
      padding: const EdgeInsets.all(20.0),
      color: const Color(0xFF151515),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('About Us', style: _sectionHeaderStyle),
          const SizedBox(height: 20),
          ClipRRect(
            borderRadius: BorderRadius.circular(12),
            child: Image.asset('assets/images/about-1.jpg'),
          ),
          const SizedBox(height: 20),
          Text(
            "Welcome to NT Barbershop, your premier destination for top-notch grooming services. Our skilled barbers are dedicated to providing you with a personalized experience that leaves you looking sharp and feeling confident.",
            style: _bodyTextStyle,
          ),
        ],
      ),
    );
  }

  Widget _buildSectionHeader(String title, TextStyle style) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20.0, 30.0, 20.0, 20.0),
      child: Text(title, style: style),
    );
  }

  Widget _buildGallerySection() {
    final galleryImages = [
      'assets/images/portfolio-1.jpg',
      'assets/images/portfolio-2.jpg',
      'assets/images/portfolio-3.jpg',
      'assets/images/portfolio-4.jpg',
      'assets/images/portfolio-5.jpg',
      'assets/images/portfolio-6.jpg',
    ];

    return SizedBox(
      height: 160,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 14.0),
        itemCount: galleryImages.length,
        itemBuilder: (context, index) {
          return Container(
            width: 130,
            margin: const EdgeInsets.symmetric(horizontal: 6.0),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(12.0),
              child: Image.asset(galleryImages[index], fit: BoxFit.cover),
            ),
          );
        },
      ),
    );
  }

  Widget _buildServiceCategory(String categoryName, List services) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            categoryName.toUpperCase(),
            style: GoogleFonts.montserrat(
              color: Colors.white70,
              fontSize: 16,
              fontWeight: FontWeight.w600,
              letterSpacing: 1.1,
            ),
          ),
          const SizedBox(height: 10),
          ...services.map((service) => _buildServiceTile(service)).toList(),
          const SizedBox(height: 20),
        ],
      ),
    );
  }

  Widget _buildServiceTile(Map<String, dynamic> service) {
    return Container(
      margin: const EdgeInsets.only(bottom: 12.0),
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        color: const Color(0xFF1c1c1c),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(service['service_name'], style: _cardTitleStyle),
                const SizedBox(height: 4),
                Text(
                  service['service_description'],
                  style: _bodyTextStyle.copyWith(fontSize: 12),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ],
            ),
          ),
          const SizedBox(width: 16),
          Text(
            'RM${service['service_price']}',
            style: GoogleFonts.montserrat(
                color: Colors.amber[600],
                fontSize: 16,
                fontWeight: FontWeight.bold),
          ),
        ],
      ),
    );
  }

  Widget _buildTeamSection(List team) {
    return SizedBox(
      height: 180,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 14.0),
        itemCount: team.length,
        itemBuilder: (context, index) {
          final teamImages = [
            'assets/images/team-1.jpg',
            'assets/images/team-2.jpg',
            'assets/images/team-3.jpg',
            'assets/images/team-4.jpg',
          ];
          final imagePath = teamImages[index % teamImages.length];

          return _buildTeamMemberCard(
            imagePath,
            '${team[index]['first_name']} ${team[index]['last_name']}',
          );
        },
      ),
    );
  }

  Widget _buildTeamMemberCard(String imagePath, String name) {
    return Container(
      width: 140,
      margin: const EdgeInsets.symmetric(horizontal: 6.0),
      child: Column(
        children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(12.0),
            child: Image.asset(
              imagePath,
              height: 120,
              width: 120,
              fit: BoxFit.cover,
            ),
          ),
          const SizedBox(height: 10),
          Text(
            name,
            textAlign: TextAlign.center,
            style: _bodyTextStyle.copyWith(
                color: Colors.white, fontWeight: FontWeight.w500),
            maxLines: 2,
          ),
        ],
      ),
    );
  }
}
