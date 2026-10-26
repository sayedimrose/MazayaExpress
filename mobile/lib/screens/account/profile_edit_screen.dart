import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/auth_session.dart';

/// Edit profile — name, email, phone.
class ProfileEditScreen extends StatefulWidget {
  const ProfileEditScreen({super.key});

  @override
  State<ProfileEditScreen> createState() => _ProfileEditScreenState();
}

class _ProfileEditScreenState extends State<ProfileEditScreen> {
  late final TextEditingController _name;
  late final TextEditingController _email;
  late final TextEditingController _phone;
  late final TextEditingController _age;
  String? _gender;
  bool _loading = false;
  bool _saved = false;
  String? _error;

  @override
  void initState() {
    super.initState();
    _name = TextEditingController(text: AuthSession.name ?? '');
    _email = TextEditingController(text: AuthSession.email ?? '');
    _phone = TextEditingController(text: AuthSession.phone ?? '');
    _age = TextEditingController(text: AuthSession.age ?? '');
    _gender = AuthSession.gender;
  }

  @override
  void dispose() {
    _name.dispose();
    _email.dispose();
    _phone.dispose();
    _age.dispose();
    super.dispose();
  }

  Future<void> _save() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final data = await ApiClient.updateProfile(
        name: _name.text.trim(),
        email: _email.text.trim(),
        phone: _phone.text.trim(),
        gender: _gender,
        age: _age.text.trim(),
      );
      if (!mounted) return;
      if (data['success'] == true) {
        final user = (data['user'] as Map?)?.cast<String, dynamic>() ?? const {};
        await AuthSession.updateUser(user);
        setState(() {
          _loading = false;
          _saved = true;
        });
      } else {
        setState(() {
          _loading = false;
          _error = (data['message'] as String?) ?? context.tr('error_network');
        });
      }
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = context.tr('error_network');
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      appBar: AppBar(title: Text(context.tr('profile_title'))),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: _saved ? _buildSaved() : _buildForm(),
      ),
    );
  }

  Widget _buildForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        _ProfileField(
          label: context.tr('register_full_name'),
          controller: _name,
          icon: Icons.person_outline_rounded,
          hint: context.tr('register_full_name_placeholder'),
        ),
        const SizedBox(height: 16),
        _ProfileField(
          label: context.tr('register_email'),
          controller: _email,
          icon: Icons.email_outlined,
          hint: context.tr('register_email_placeholder'),
          keyboardType: TextInputType.emailAddress,
          badge: _verifyBadge(AuthSession.emailVerified),
        ),
        const SizedBox(height: 16),
        _ProfileField(
          label: context.tr('register_phone'),
          controller: _phone,
          icon: Icons.phone_outlined,
          hint: context.tr('register_phone_placeholder'),
          keyboardType: TextInputType.phone,
          badge: _verifyBadge(AuthSession.phoneVerified),
        ),
        const SizedBox(height: 16),
        _genderField(),
        const SizedBox(height: 16),
        _ProfileField(
          label: context.tr('register_age'),
          controller: _age,
          icon: Icons.cake_outlined,
          hint: context.tr('register_age_placeholder'),
          keyboardType: TextInputType.number,
        ),
        if (_error != null) ...[
          const SizedBox(height: 14),
          Text(_error!, style: const TextStyle(fontSize: 12, color: AppColors.danger)),
        ],
        const SizedBox(height: 24),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _loading ? null : _save,
            style: FilledButton.styleFrom(
              backgroundColor: AppColors.brand700,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              textStyle: const TextStyle(fontSize: 14.5, fontWeight: FontWeight.w700),
            ),
            child: _loading
                ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                : Text(context.tr('save')),
          ),
        ),
      ],
    );
  }

  Widget _buildSaved() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.center,
      children: [
        const SizedBox(height: 40),
        Container(
          width: 72, height: 72,
          decoration: const BoxDecoration(color: AppColors.successSoft, shape: BoxShape.circle),
          child: const Icon(Icons.check_rounded, size: 34, color: AppColors.brand700),
        ),
        const SizedBox(height: 20),
        Text(context.tr('profile_saved'),
          textAlign: TextAlign.center,
          style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w700, color: AppColors.textPrimary)),
        const SizedBox(height: 24),
        SizedBox(
          height: 48,
          child: OutlinedButton(
            onPressed: () => Navigator.of(context).pop(),
            style: OutlinedButton.styleFrom(
              foregroundColor: AppColors.brand700,
              side: const BorderSide(color: AppColors.brand700),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              textStyle: const TextStyle(fontSize: 14.5, fontWeight: FontWeight.w700),
            ),
            child: Text(context.tr('back')),
          ),
        ),
      ],
    );
  }

  Widget _verifyBadge(bool verified) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
      decoration: BoxDecoration(
        color: verified ? AppColors.successSoft : const Color(0xFFFFF3CD),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        context.tr(verified ? 'verified' : 'not_verified'),
        style: TextStyle(
          fontSize: 10,
          fontWeight: FontWeight.w700,
          color: verified ? AppColors.brand700 : const Color(0xFF8A6D1F),
        ),
      ),
    );
  }

  Widget _genderField() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          context.tr('register_gender'),
          style: const TextStyle(
            fontSize: 12,
            fontWeight: FontWeight.w700,
            color: AppColors.brand700,
          ),
        ),
        const SizedBox(height: 6),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 14),
          decoration: BoxDecoration(
            color: AppColors.background,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppColors.border),
          ),
          child: DropdownButton<String>(
            value: _gender,
            isExpanded: true,
            underline: const SizedBox.shrink(),
            borderRadius: BorderRadius.circular(10),
            style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
            hint: Text(
              context.tr('register_gender'),
              style: const TextStyle(fontSize: 13, color: AppColors.textFaint),
            ),
            items: [
              DropdownMenuItem(
                value: 'male',
                child: Text(context.tr('register_male')),
              ),
              DropdownMenuItem(
                value: 'female',
                child: Text(context.tr('register_female')),
              ),
            ],
            onChanged: (v) => setState(() => _gender = v),
          ),
        ),
      ],
    );
  }
}

class _ProfileField extends StatelessWidget {
  const _ProfileField({
    required this.label,
    required this.controller,
    required this.icon,
    required this.hint,
    this.keyboardType,
    this.badge,
  });
  final String label;
  final TextEditingController controller;
  final IconData icon;
  final String hint;
  final TextInputType? keyboardType;
  final Widget? badge;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Wrap(
          spacing: 8,
          runSpacing: 4,
          crossAxisAlignment: WrapCrossAlignment.center,
          children: [
            Text(label, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w700, color: AppColors.brand700)),
            ?badge,
          ],
        ),
        const SizedBox(height: 6),
        TextField(
          controller: controller,
          keyboardType: keyboardType,
          textInputAction: TextInputAction.next,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: InputDecoration(
            hintText: hint,
            hintStyle: const TextStyle(fontSize: 13, color: AppColors.textFaint),
            prefixIcon: Icon(icon, size: 20, color: AppColors.textMuted),
            filled: true,
            fillColor: AppColors.background,
            isDense: true,
            contentPadding: const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(color: AppColors.border),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(color: AppColors.brand700, width: 1.6),
            ),
          ),
        ),
      ],
    );
  }
}
