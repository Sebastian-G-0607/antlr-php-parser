<?php

/*
 * Generated from Golampi.g4 by ANTLR 4.13.2
 */

namespace {
	use Antlr\Antlr4\Runtime\Atn\ATN;
	use Antlr\Antlr4\Runtime\Atn\ATNDeserializer;
	use Antlr\Antlr4\Runtime\Atn\ParserATNSimulator;
	use Antlr\Antlr4\Runtime\Dfa\DFA;
	use Antlr\Antlr4\Runtime\Error\Exceptions\FailedPredicateException;
	use Antlr\Antlr4\Runtime\Error\Exceptions\NoViableAltException;
	use Antlr\Antlr4\Runtime\PredictionContexts\PredictionContextCache;
	use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
	use Antlr\Antlr4\Runtime\RuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\TokenStream;
	use Antlr\Antlr4\Runtime\Vocabulary;
	use Antlr\Antlr4\Runtime\VocabularyImpl;
	use Antlr\Antlr4\Runtime\RuntimeMetaData;
	use Antlr\Antlr4\Runtime\Parser;

	final class GolampiParser extends Parser
	{
		public const T__0 = 1, T__1 = 2, T__2 = 3, T__3 = 4, T__4 = 5, T__5 = 6, 
               T__6 = 7, T__7 = 8, T__8 = 9, T__9 = 10, T__10 = 11, T__11 = 12, 
               T__12 = 13, T__13 = 14, T__14 = 15, T__15 = 16, T__16 = 17, 
               T__17 = 18, T__18 = 19, T__19 = 20, T__20 = 21, T__21 = 22, 
               T__22 = 23, T__23 = 24, T__24 = 25, T__25 = 26, T__26 = 27, 
               T__27 = 28, T__28 = 29, T__29 = 30, T__30 = 31, T__31 = 32, 
               T__32 = 33, T__33 = 34, T__34 = 35, T__35 = 36, T__36 = 37, 
               T__37 = 38, T__38 = 39, T__39 = 40, T__40 = 41, T__41 = 42, 
               T__42 = 43, T__43 = 44, T__44 = 45, BOOL = 46, ID = 47, INT = 48, 
               FLOAT = 49, STRING = 50, RUNE = 51, WS = 52, LINE_COMMENT = 53, 
               BLOCK_COMMENT = 54;

		public const RULE_start = 0, RULE_decl = 1, RULE_inst = 2, RULE_paramList = 3, 
               RULE_param = 4, RULE_returnTypeList = 5, RULE_stmt = 6, RULE_forInit = 7, 
               RULE_case = 8, RULE_expr = 9, RULE_call = 10, RULE_expList = 11, 
               RULE_asgnOp = 12, RULE_primitive = 13, RULE_type = 14;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'start', 'decl', 'inst', 'paramList', 'param', 'returnTypeList', 'stmt', 
			'forInit', 'case', 'expr', 'call', 'expList', 'asgnOp', 'primitive', 
			'type'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", "','", "'='", "'const'", "'func'", "'('", "')'", "'{'", 
		    "'}'", "':='", "'*'", "'if'", "'else'", "'switch'", "'default'", "':'", 
		    "'for'", "';'", "'continue'", "'break'", "'return'", "'case'", "'-'", 
		    "'/'", "'%'", "'+'", "'<'", "'>'", "'<='", "'>='", "'=='", "'!='", 
		    "'&&'", "'||'", "'['", "']'", "'+='", "'-='", "'*='", "'/='", "'int'", 
		    "'float'", "'bool'", "'rune'", "'string'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, null, null, null, null, null, null, null, null, null, 
		    null, null, "BOOL", "ID", "INT", "FLOAT", "STRING", "RUNE", "WS", 
		    "LINE_COMMENT", "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 54, 297, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 1, 0, 4, 0, 32, 8, 0, 11, 0, 12, 0, 33, 1, 0, 1, 0, 1, 1, 1, 1, 
		    1, 1, 1, 1, 5, 1, 42, 8, 1, 10, 1, 12, 1, 45, 9, 1, 1, 1, 1, 1, 1, 
		    1, 1, 1, 1, 1, 5, 1, 52, 8, 1, 10, 1, 12, 1, 55, 9, 1, 3, 1, 57, 8, 
		    1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 3, 
		    1, 69, 8, 1, 1, 1, 1, 1, 3, 1, 73, 8, 1, 1, 1, 1, 1, 5, 1, 77, 8, 
		    1, 10, 1, 12, 1, 80, 9, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 1, 86, 8, 1, 
		    10, 1, 12, 1, 89, 9, 1, 1, 1, 1, 1, 1, 1, 1, 1, 5, 1, 95, 8, 1, 10, 
		    1, 12, 1, 98, 9, 1, 3, 1, 100, 8, 1, 1, 2, 1, 2, 3, 2, 104, 8, 2, 
		    1, 3, 1, 3, 1, 3, 5, 3, 109, 8, 3, 10, 3, 12, 3, 112, 9, 3, 1, 4, 
		    1, 4, 1, 4, 1, 4, 1, 4, 3, 4, 119, 8, 4, 1, 5, 1, 5, 1, 5, 5, 5, 124, 
		    8, 5, 10, 5, 12, 5, 127, 9, 5, 1, 6, 1, 6, 1, 6, 5, 6, 132, 8, 6, 
		    10, 6, 12, 6, 135, 9, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 3, 6, 
		    143, 8, 6, 1, 6, 1, 6, 1, 6, 1, 6, 5, 6, 149, 8, 6, 10, 6, 12, 6, 
		    152, 9, 6, 1, 6, 1, 6, 1, 6, 5, 6, 157, 8, 6, 10, 6, 12, 6, 160, 9, 
		    6, 1, 6, 1, 6, 1, 6, 1, 6, 3, 6, 166, 8, 6, 1, 6, 1, 6, 3, 6, 170, 
		    8, 6, 1, 6, 1, 6, 3, 6, 174, 8, 6, 1, 6, 1, 6, 1, 6, 1, 6, 1, 6, 3, 
		    6, 181, 8, 6, 3, 6, 183, 8, 6, 1, 7, 1, 7, 3, 7, 187, 8, 7, 1, 8, 
		    1, 8, 1, 8, 1, 8, 5, 8, 193, 8, 8, 10, 8, 12, 8, 196, 9, 8, 1, 8, 
		    1, 8, 5, 8, 200, 8, 8, 10, 8, 12, 8, 203, 9, 8, 1, 9, 1, 9, 1, 9, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 
		    3, 9, 219, 8, 9, 1, 9, 1, 9, 3, 9, 223, 8, 9, 1, 9, 3, 9, 226, 8, 
		    9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 
		    9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 
		    9, 1, 9, 1, 9, 4, 9, 252, 8, 9, 11, 9, 12, 9, 253, 5, 9, 256, 8, 9, 
		    10, 9, 12, 9, 259, 9, 9, 1, 10, 1, 10, 3, 10, 263, 8, 10, 1, 10, 1, 
		    10, 1, 10, 1, 10, 1, 10, 3, 10, 270, 8, 10, 1, 11, 1, 11, 1, 11, 5, 
		    11, 275, 8, 11, 10, 11, 12, 11, 278, 9, 11, 1, 12, 1, 12, 1, 13, 1, 
		    13, 1, 14, 1, 14, 1, 14, 1, 14, 1, 14, 4, 14, 289, 8, 14, 11, 14, 
		    12, 14, 290, 1, 14, 1, 14, 3, 14, 295, 8, 14, 1, 14, 0, 1, 18, 15, 
		    0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 0, 6, 2, 0, 
		    11, 11, 24, 25, 2, 0, 23, 23, 26, 26, 1, 0, 27, 30, 1, 0, 31, 32, 
		    2, 0, 3, 3, 37, 40, 1, 0, 41, 45, 339, 0, 31, 1, 0, 0, 0, 2, 99, 1, 
		    0, 0, 0, 4, 103, 1, 0, 0, 0, 6, 105, 1, 0, 0, 0, 8, 118, 1, 0, 0, 
		    0, 10, 120, 1, 0, 0, 0, 12, 182, 1, 0, 0, 0, 14, 186, 1, 0, 0, 0, 
		    16, 188, 1, 0, 0, 0, 18, 225, 1, 0, 0, 0, 20, 269, 1, 0, 0, 0, 22, 
		    271, 1, 0, 0, 0, 24, 279, 1, 0, 0, 0, 26, 281, 1, 0, 0, 0, 28, 294, 
		    1, 0, 0, 0, 30, 32, 3, 2, 1, 0, 31, 30, 1, 0, 0, 0, 32, 33, 1, 0, 
		    0, 0, 33, 31, 1, 0, 0, 0, 33, 34, 1, 0, 0, 0, 34, 35, 1, 0, 0, 0, 
		    35, 36, 5, 0, 0, 1, 36, 1, 1, 0, 0, 0, 37, 38, 5, 1, 0, 0, 38, 43, 
		    5, 47, 0, 0, 39, 40, 5, 2, 0, 0, 40, 42, 5, 47, 0, 0, 41, 39, 1, 0, 
		    0, 0, 42, 45, 1, 0, 0, 0, 43, 41, 1, 0, 0, 0, 43, 44, 1, 0, 0, 0, 
		    44, 46, 1, 0, 0, 0, 45, 43, 1, 0, 0, 0, 46, 56, 3, 28, 14, 0, 47, 
		    48, 5, 3, 0, 0, 48, 53, 3, 18, 9, 0, 49, 50, 5, 2, 0, 0, 50, 52, 3, 
		    18, 9, 0, 51, 49, 1, 0, 0, 0, 52, 55, 1, 0, 0, 0, 53, 51, 1, 0, 0, 
		    0, 53, 54, 1, 0, 0, 0, 54, 57, 1, 0, 0, 0, 55, 53, 1, 0, 0, 0, 56, 
		    47, 1, 0, 0, 0, 56, 57, 1, 0, 0, 0, 57, 100, 1, 0, 0, 0, 58, 59, 5, 
		    4, 0, 0, 59, 60, 5, 47, 0, 0, 60, 61, 3, 28, 14, 0, 61, 62, 5, 3, 
		    0, 0, 62, 63, 3, 18, 9, 0, 63, 100, 1, 0, 0, 0, 64, 65, 5, 5, 0, 0, 
		    65, 66, 5, 47, 0, 0, 66, 68, 5, 6, 0, 0, 67, 69, 3, 6, 3, 0, 68, 67, 
		    1, 0, 0, 0, 68, 69, 1, 0, 0, 0, 69, 70, 1, 0, 0, 0, 70, 72, 5, 7, 
		    0, 0, 71, 73, 3, 10, 5, 0, 72, 71, 1, 0, 0, 0, 72, 73, 1, 0, 0, 0, 
		    73, 74, 1, 0, 0, 0, 74, 78, 5, 8, 0, 0, 75, 77, 3, 4, 2, 0, 76, 75, 
		    1, 0, 0, 0, 77, 80, 1, 0, 0, 0, 78, 76, 1, 0, 0, 0, 78, 79, 1, 0, 
		    0, 0, 79, 81, 1, 0, 0, 0, 80, 78, 1, 0, 0, 0, 81, 100, 5, 9, 0, 0, 
		    82, 87, 5, 47, 0, 0, 83, 84, 5, 2, 0, 0, 84, 86, 5, 47, 0, 0, 85, 
		    83, 1, 0, 0, 0, 86, 89, 1, 0, 0, 0, 87, 85, 1, 0, 0, 0, 87, 88, 1, 
		    0, 0, 0, 88, 90, 1, 0, 0, 0, 89, 87, 1, 0, 0, 0, 90, 91, 5, 10, 0, 
		    0, 91, 96, 3, 18, 9, 0, 92, 93, 5, 2, 0, 0, 93, 95, 3, 18, 9, 0, 94, 
		    92, 1, 0, 0, 0, 95, 98, 1, 0, 0, 0, 96, 94, 1, 0, 0, 0, 96, 97, 1, 
		    0, 0, 0, 97, 100, 1, 0, 0, 0, 98, 96, 1, 0, 0, 0, 99, 37, 1, 0, 0, 
		    0, 99, 58, 1, 0, 0, 0, 99, 64, 1, 0, 0, 0, 99, 82, 1, 0, 0, 0, 100, 
		    3, 1, 0, 0, 0, 101, 104, 3, 2, 1, 0, 102, 104, 3, 12, 6, 0, 103, 101, 
		    1, 0, 0, 0, 103, 102, 1, 0, 0, 0, 104, 5, 1, 0, 0, 0, 105, 110, 3, 
		    8, 4, 0, 106, 107, 5, 2, 0, 0, 107, 109, 3, 8, 4, 0, 108, 106, 1, 
		    0, 0, 0, 109, 112, 1, 0, 0, 0, 110, 108, 1, 0, 0, 0, 110, 111, 1, 
		    0, 0, 0, 111, 7, 1, 0, 0, 0, 112, 110, 1, 0, 0, 0, 113, 114, 5, 47, 
		    0, 0, 114, 119, 3, 28, 14, 0, 115, 116, 5, 47, 0, 0, 116, 117, 5, 
		    11, 0, 0, 117, 119, 3, 28, 14, 0, 118, 113, 1, 0, 0, 0, 118, 115, 
		    1, 0, 0, 0, 119, 9, 1, 0, 0, 0, 120, 125, 3, 28, 14, 0, 121, 122, 
		    5, 2, 0, 0, 122, 124, 3, 28, 14, 0, 123, 121, 1, 0, 0, 0, 124, 127, 
		    1, 0, 0, 0, 125, 123, 1, 0, 0, 0, 125, 126, 1, 0, 0, 0, 126, 11, 1, 
		    0, 0, 0, 127, 125, 1, 0, 0, 0, 128, 183, 3, 18, 9, 0, 129, 133, 5, 
		    8, 0, 0, 130, 132, 3, 4, 2, 0, 131, 130, 1, 0, 0, 0, 132, 135, 1, 
		    0, 0, 0, 133, 131, 1, 0, 0, 0, 133, 134, 1, 0, 0, 0, 134, 136, 1, 
		    0, 0, 0, 135, 133, 1, 0, 0, 0, 136, 183, 5, 9, 0, 0, 137, 138, 5, 
		    12, 0, 0, 138, 139, 3, 18, 9, 0, 139, 142, 3, 12, 6, 0, 140, 141, 
		    5, 13, 0, 0, 141, 143, 3, 12, 6, 0, 142, 140, 1, 0, 0, 0, 142, 143, 
		    1, 0, 0, 0, 143, 183, 1, 0, 0, 0, 144, 145, 5, 14, 0, 0, 145, 146, 
		    3, 18, 9, 0, 146, 150, 5, 8, 0, 0, 147, 149, 3, 16, 8, 0, 148, 147, 
		    1, 0, 0, 0, 149, 152, 1, 0, 0, 0, 150, 148, 1, 0, 0, 0, 150, 151, 
		    1, 0, 0, 0, 151, 153, 1, 0, 0, 0, 152, 150, 1, 0, 0, 0, 153, 154, 
		    5, 15, 0, 0, 154, 158, 5, 16, 0, 0, 155, 157, 3, 4, 2, 0, 156, 155, 
		    1, 0, 0, 0, 157, 160, 1, 0, 0, 0, 158, 156, 1, 0, 0, 0, 158, 159, 
		    1, 0, 0, 0, 159, 161, 1, 0, 0, 0, 160, 158, 1, 0, 0, 0, 161, 162, 
		    5, 9, 0, 0, 162, 183, 1, 0, 0, 0, 163, 165, 5, 17, 0, 0, 164, 166, 
		    3, 14, 7, 0, 165, 164, 1, 0, 0, 0, 165, 166, 1, 0, 0, 0, 166, 169, 
		    1, 0, 0, 0, 167, 168, 5, 18, 0, 0, 168, 170, 3, 18, 9, 0, 169, 167, 
		    1, 0, 0, 0, 169, 170, 1, 0, 0, 0, 170, 173, 1, 0, 0, 0, 171, 172, 
		    5, 18, 0, 0, 172, 174, 3, 18, 9, 0, 173, 171, 1, 0, 0, 0, 173, 174, 
		    1, 0, 0, 0, 174, 175, 1, 0, 0, 0, 175, 183, 3, 12, 6, 0, 176, 183, 
		    5, 19, 0, 0, 177, 183, 5, 20, 0, 0, 178, 180, 5, 21, 0, 0, 179, 181, 
		    3, 22, 11, 0, 180, 179, 1, 0, 0, 0, 180, 181, 1, 0, 0, 0, 181, 183, 
		    1, 0, 0, 0, 182, 128, 1, 0, 0, 0, 182, 129, 1, 0, 0, 0, 182, 137, 
		    1, 0, 0, 0, 182, 144, 1, 0, 0, 0, 182, 163, 1, 0, 0, 0, 182, 176, 
		    1, 0, 0, 0, 182, 177, 1, 0, 0, 0, 182, 178, 1, 0, 0, 0, 183, 13, 1, 
		    0, 0, 0, 184, 187, 3, 2, 1, 0, 185, 187, 3, 18, 9, 0, 186, 184, 1, 
		    0, 0, 0, 186, 185, 1, 0, 0, 0, 187, 15, 1, 0, 0, 0, 188, 189, 5, 22, 
		    0, 0, 189, 194, 3, 18, 9, 0, 190, 191, 5, 2, 0, 0, 191, 193, 3, 18, 
		    9, 0, 192, 190, 1, 0, 0, 0, 193, 196, 1, 0, 0, 0, 194, 192, 1, 0, 
		    0, 0, 194, 195, 1, 0, 0, 0, 195, 197, 1, 0, 0, 0, 196, 194, 1, 0, 
		    0, 0, 197, 201, 5, 16, 0, 0, 198, 200, 3, 4, 2, 0, 199, 198, 1, 0, 
		    0, 0, 200, 203, 1, 0, 0, 0, 201, 199, 1, 0, 0, 0, 201, 202, 1, 0, 
		    0, 0, 202, 17, 1, 0, 0, 0, 203, 201, 1, 0, 0, 0, 204, 205, 6, 9, -1, 
		    0, 205, 206, 5, 23, 0, 0, 206, 226, 3, 18, 9, 17, 207, 208, 5, 6, 
		    0, 0, 208, 209, 3, 18, 9, 0, 209, 210, 5, 7, 0, 0, 210, 226, 1, 0, 
		    0, 0, 211, 226, 5, 48, 0, 0, 212, 226, 5, 49, 0, 0, 213, 226, 5, 46, 
		    0, 0, 214, 226, 5, 50, 0, 0, 215, 226, 5, 51, 0, 0, 216, 226, 5, 47, 
		    0, 0, 217, 219, 3, 28, 14, 0, 218, 217, 1, 0, 0, 0, 218, 219, 1, 0, 
		    0, 0, 219, 220, 1, 0, 0, 0, 220, 222, 5, 8, 0, 0, 221, 223, 3, 22, 
		    11, 0, 222, 221, 1, 0, 0, 0, 222, 223, 1, 0, 0, 0, 223, 224, 1, 0, 
		    0, 0, 224, 226, 5, 9, 0, 0, 225, 204, 1, 0, 0, 0, 225, 207, 1, 0, 
		    0, 0, 225, 211, 1, 0, 0, 0, 225, 212, 1, 0, 0, 0, 225, 213, 1, 0, 
		    0, 0, 225, 214, 1, 0, 0, 0, 225, 215, 1, 0, 0, 0, 225, 216, 1, 0, 
		    0, 0, 225, 218, 1, 0, 0, 0, 226, 257, 1, 0, 0, 0, 227, 228, 10, 15, 
		    0, 0, 228, 229, 7, 0, 0, 0, 229, 256, 3, 18, 9, 16, 230, 231, 10, 
		    14, 0, 0, 231, 232, 7, 1, 0, 0, 232, 256, 3, 18, 9, 15, 233, 234, 
		    10, 13, 0, 0, 234, 235, 7, 2, 0, 0, 235, 256, 3, 18, 9, 14, 236, 237, 
		    10, 12, 0, 0, 237, 238, 7, 3, 0, 0, 238, 256, 3, 18, 9, 13, 239, 240, 
		    10, 11, 0, 0, 240, 241, 5, 33, 0, 0, 241, 256, 3, 18, 9, 12, 242, 
		    243, 10, 10, 0, 0, 243, 244, 5, 34, 0, 0, 244, 256, 3, 18, 9, 11, 
		    245, 246, 10, 9, 0, 0, 246, 247, 3, 24, 12, 0, 247, 248, 3, 18, 9, 
		    9, 248, 256, 1, 0, 0, 0, 249, 251, 10, 16, 0, 0, 250, 252, 3, 20, 
		    10, 0, 251, 250, 1, 0, 0, 0, 252, 253, 1, 0, 0, 0, 253, 251, 1, 0, 
		    0, 0, 253, 254, 1, 0, 0, 0, 254, 256, 1, 0, 0, 0, 255, 227, 1, 0, 
		    0, 0, 255, 230, 1, 0, 0, 0, 255, 233, 1, 0, 0, 0, 255, 236, 1, 0, 
		    0, 0, 255, 239, 1, 0, 0, 0, 255, 242, 1, 0, 0, 0, 255, 245, 1, 0, 
		    0, 0, 255, 249, 1, 0, 0, 0, 256, 259, 1, 0, 0, 0, 257, 255, 1, 0, 
		    0, 0, 257, 258, 1, 0, 0, 0, 258, 19, 1, 0, 0, 0, 259, 257, 1, 0, 0, 
		    0, 260, 262, 5, 6, 0, 0, 261, 263, 3, 22, 11, 0, 262, 261, 1, 0, 0, 
		    0, 262, 263, 1, 0, 0, 0, 263, 264, 1, 0, 0, 0, 264, 270, 5, 7, 0, 
		    0, 265, 266, 5, 35, 0, 0, 266, 267, 3, 18, 9, 0, 267, 268, 5, 36, 
		    0, 0, 268, 270, 1, 0, 0, 0, 269, 260, 1, 0, 0, 0, 269, 265, 1, 0, 
		    0, 0, 270, 21, 1, 0, 0, 0, 271, 276, 3, 18, 9, 0, 272, 273, 5, 2, 
		    0, 0, 273, 275, 3, 18, 9, 0, 274, 272, 1, 0, 0, 0, 275, 278, 1, 0, 
		    0, 0, 276, 274, 1, 0, 0, 0, 276, 277, 1, 0, 0, 0, 277, 23, 1, 0, 0, 
		    0, 278, 276, 1, 0, 0, 0, 279, 280, 7, 4, 0, 0, 280, 25, 1, 0, 0, 0, 
		    281, 282, 7, 5, 0, 0, 282, 27, 1, 0, 0, 0, 283, 295, 3, 26, 13, 0, 
		    284, 285, 5, 35, 0, 0, 285, 286, 3, 18, 9, 0, 286, 287, 5, 36, 0, 
		    0, 287, 289, 1, 0, 0, 0, 288, 284, 1, 0, 0, 0, 289, 290, 1, 0, 0, 
		    0, 290, 288, 1, 0, 0, 0, 290, 291, 1, 0, 0, 0, 291, 292, 1, 0, 0, 
		    0, 292, 293, 3, 26, 13, 0, 293, 295, 1, 0, 0, 0, 294, 283, 1, 0, 0, 
		    0, 294, 288, 1, 0, 0, 0, 295, 29, 1, 0, 0, 0, 37, 33, 43, 53, 56, 
		    68, 72, 78, 87, 96, 99, 103, 110, 118, 125, 133, 142, 150, 158, 165, 
		    169, 173, 180, 182, 186, 194, 201, 218, 222, 225, 253, 255, 257, 262, 
		    269, 276, 290, 294];
		protected static $atn;
		protected static $decisionToDFA;
		protected static $sharedContextCache;

		public function __construct(TokenStream $input)
		{
			parent::__construct($input);

			self::initialize();

			$this->interp = new ParserATNSimulator($this, self::$atn, self::$decisionToDFA, self::$sharedContextCache);
		}

		private static function initialize(): void
		{
			if (self::$atn !== null) {
				return;
			}

			RuntimeMetaData::checkVersion('4.13.2', RuntimeMetaData::VERSION);

			$atn = (new ATNDeserializer())->deserialize(self::SERIALIZED_ATN);

			$decisionToDFA = [];
			for ($i = 0, $count = $atn->getNumberOfDecisions(); $i < $count; $i++) {
				$decisionToDFA[] = new DFA($atn->getDecisionState($i), $i);
			}

			self::$atn = $atn;
			self::$decisionToDFA = $decisionToDFA;
			self::$sharedContextCache = new PredictionContextCache();
		}

		public function getGrammarFileName(): string
		{
			return "Golampi.g4";
		}

		public function getRuleNames(): array
		{
			return self::RULE_NAMES;
		}

		public function getSerializedATN(): array
		{
			return self::SERIALIZED_ATN;
		}

		public function getATN(): ATN
		{
			return self::$atn;
		}

		public function getVocabulary(): Vocabulary
        {
            static $vocabulary;

			return $vocabulary = $vocabulary ?? new VocabularyImpl(self::LITERAL_NAMES, self::SYMBOLIC_NAMES);
        }

		/**
		 * @throws RecognitionException
		 */
		public function start(): Context\StartContext
		{
		    $localContext = new Context\StartContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 0, self::RULE_start);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(31); 
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        do {
		        	$this->setState(30);
		        	$this->decl();
		        	$this->setState(33); 
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        } while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 140737488355378) !== 0));
		        $this->setState(35);
		        $this->match(self::EOF);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function decl(): Context\DeclContext
		{
		    $localContext = new Context\DeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 2, self::RULE_decl);

		    try {
		        $this->setState(99);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__0:
		            	$localContext = new Context\VarDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(37);
		            	$this->match(self::T__0);
		            	$this->setState(38);
		            	$this->match(self::ID);
		            	$this->setState(43);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(39);
		            		$this->match(self::T__1);
		            		$this->setState(40);
		            		$this->match(self::ID);
		            		$this->setState(45);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(46);
		            	$this->type();
		            	$this->setState(56);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::T__2) {
		            		$this->setState(47);
		            		$this->match(self::T__2);
		            		$this->setState(48);
		            		$this->recursiveExpr(0);
		            		$this->setState(53);
		            		$this->errorHandler->sync($this);

		            		$_la = $this->input->LA(1);
		            		while ($_la === self::T__1) {
		            			$this->setState(49);
		            			$this->match(self::T__1);
		            			$this->setState(50);
		            			$this->recursiveExpr(0);
		            			$this->setState(55);
		            			$this->errorHandler->sync($this);
		            			$_la = $this->input->LA(1);
		            		}
		            	}
		            	break;

		            case self::T__3:
		            	$localContext = new Context\ConstDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(58);
		            	$this->match(self::T__3);
		            	$this->setState(59);
		            	$this->match(self::ID);
		            	$this->setState(60);
		            	$this->type();
		            	$this->setState(61);
		            	$this->match(self::T__2);
		            	$this->setState(62);
		            	$this->recursiveExpr(0);
		            	break;

		            case self::T__4:
		            	$localContext = new Context\FuncDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(64);
		            	$this->match(self::T__4);
		            	$this->setState(65);
		            	$this->match(self::ID);
		            	$this->setState(66);
		            	$this->match(self::T__5);
		            	$this->setState(68);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::ID) {
		            		$this->setState(67);
		            		$this->paramList();
		            	}
		            	$this->setState(70);
		            	$this->match(self::T__6);
		            	$this->setState(72);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 68204080660480) !== 0)) {
		            		$this->setState(71);
		            		$this->returnTypeList();
		            	}
		            	$this->setState(74);
		            	$this->match(self::T__7);
		            	$this->setState(78);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434976063858) !== 0)) {
		            		$this->setState(75);
		            		$this->inst();
		            		$this->setState(80);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(81);
		            	$this->match(self::T__8);
		            	break;

		            case self::ID:
		            	$localContext = new Context\ShortVarDclContext($localContext);
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(82);
		            	$this->match(self::ID);
		            	$this->setState(87);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(83);
		            		$this->match(self::T__1);
		            		$this->setState(84);
		            		$this->match(self::ID);
		            		$this->setState(89);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(90);
		            	$this->match(self::T__9);
		            	$this->setState(91);
		            	$this->recursiveExpr(0);
		            	$this->setState(96);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while ($_la === self::T__1) {
		            		$this->setState(92);
		            		$this->match(self::T__1);
		            		$this->setState(93);
		            		$this->recursiveExpr(0);
		            		$this->setState(98);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function inst(): Context\InstContext
		{
		    $localContext = new Context\InstContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 4, self::RULE_inst);

		    try {
		        $this->setState(103);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 10, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(101);
		        	    $this->decl();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(102);
		        	    $this->stmt();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function paramList(): Context\ParamListContext
		{
		    $localContext = new Context\ParamListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 6, self::RULE_paramList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(105);
		        $this->param();
		        $this->setState(110);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(106);
		        	$this->match(self::T__1);
		        	$this->setState(107);
		        	$this->param();
		        	$this->setState(112);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function param(): Context\ParamContext
		{
		    $localContext = new Context\ParamContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 8, self::RULE_param);

		    try {
		        $this->setState(118);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 12, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ValueParamContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(113);
		        	    $this->match(self::ID);
		        	    $this->setState(114);
		        	    $this->type();
		        	break;

		        	case 2:
		        	    $localContext = new Context\RefParamContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(115);
		        	    $this->match(self::ID);
		        	    $this->setState(116);
		        	    $this->match(self::T__10);
		        	    $this->setState(117);
		        	    $this->type();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function returnTypeList(): Context\ReturnTypeListContext
		{
		    $localContext = new Context\ReturnTypeListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_returnTypeList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(120);
		        $this->type();
		        $this->setState(125);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(121);
		        	$this->match(self::T__1);
		        	$this->setState(122);
		        	$this->type();
		        	$this->setState(127);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function stmt(): Context\StmtContext
		{
		    $localContext = new Context\StmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 12, self::RULE_stmt);

		    try {
		        $this->setState(182);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 22, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ExprStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(128);
		        	    $this->recursiveExpr(0);
		        	break;

		        	case 2:
		        	    $localContext = new Context\BlockStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(129);
		        	    $this->match(self::T__7);
		        	    $this->setState(133);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434976063858) !== 0)) {
		        	    	$this->setState(130);
		        	    	$this->inst();
		        	    	$this->setState(135);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(136);
		        	    $this->match(self::T__8);
		        	break;

		        	case 3:
		        	    $localContext = new Context\IfStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(137);
		        	    $this->match(self::T__11);
		        	    $this->setState(138);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(139);
		        	    $this->stmt();
		        	    $this->setState(142);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 15, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(140);
		        	    	    $this->match(self::T__12);
		        	    	    $this->setState(141);
		        	    	    $this->stmt();
		        	    	break;
		        	    }
		        	break;

		        	case 4:
		        	    $localContext = new Context\SwitchStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(144);
		        	    $this->match(self::T__13);
		        	    $this->setState(145);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(146);
		        	    $this->match(self::T__7);
		        	    $this->setState(150);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while ($_la === self::T__21) {
		        	    	$this->setState(147);
		        	    	$this->case_();
		        	    	$this->setState(152);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(153);
		        	    $this->match(self::T__14);
		        	    $this->setState(154);
		        	    $this->match(self::T__15);
		        	    $this->setState(158);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434976063858) !== 0)) {
		        	    	$this->setState(155);
		        	    	$this->inst();
		        	    	$this->setState(160);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(161);
		        	    $this->match(self::T__8);
		        	break;

		        	case 5:
		        	    $localContext = new Context\ForStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(163);
		        	    $this->match(self::T__16);
		        	    $this->setState(165);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 18, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(164);
		        	    	    $this->forInit();
		        	    	break;
		        	    }
		        	    $this->setState(169);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 19, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(167);
		        	    	    $this->match(self::T__17);
		        	    	    $this->setState(168);
		        	    	    $this->recursiveExpr(0);
		        	    	break;
		        	    }
		        	    $this->setState(173);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::T__17) {
		        	    	$this->setState(171);
		        	    	$this->match(self::T__17);
		        	    	$this->setState(172);
		        	    	$this->recursiveExpr(0);
		        	    }
		        	    $this->setState(175);
		        	    $this->stmt();
		        	break;

		        	case 6:
		        	    $localContext = new Context\ContinueStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(176);
		        	    $this->match(self::T__18);
		        	break;

		        	case 7:
		        	    $localContext = new Context\BreakStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(177);
		        	    $this->match(self::T__19);
		        	break;

		        	case 8:
		        	    $localContext = new Context\ReturnStmtContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(178);
		        	    $this->match(self::T__20);
		        	    $this->setState(180);
		        	    $this->errorHandler->sync($this);

		        	    switch ($this->getInterpreter()->adaptivePredict($this->input, 21, $this->ctx)) {
		        	        case 1:
		        	    	    $this->setState(179);
		        	    	    $this->expList();
		        	    	break;
		        	    }
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forInit(): Context\ForInitContext
		{
		    $localContext = new Context\ForInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_forInit);

		    try {
		        $this->setState(186);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 23, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(184);
		        	    $this->decl();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(185);
		        	    $this->recursiveExpr(0);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function case_(): Context\CaseContext
		{
		    $localContext = new Context\CaseContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 16, self::RULE_case);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(188);
		        $this->match(self::T__21);
		        $this->setState(189);
		        $this->recursiveExpr(0);
		        $this->setState(194);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(190);
		        	$this->match(self::T__1);
		        	$this->setState(191);
		        	$this->recursiveExpr(0);
		        	$this->setState(196);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(197);
		        $this->match(self::T__15);
		        $this->setState(201);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434976063858) !== 0)) {
		        	$this->setState(198);
		        	$this->inst();
		        	$this->setState(203);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expr(): Context\ExprContext
		{
			return $this->recursiveExpr(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursiveExpr(int $precedence): Context\ExprContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\ExprContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 18;
			$this->enterRecursionRule($localContext, 18, self::RULE_expr, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(225);
				$this->errorHandler->sync($this);

				switch ($this->input->LA(1)) {
				    case self::T__22:
				    	$localContext = new Context\NegateContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;

				    	$this->setState(205);
				    	$this->match(self::T__22);
				    	$this->setState(206);
				    	$this->recursiveExpr(17);
				    	break;

				    case self::T__5:
				    	$localContext = new Context\ParensContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(207);
				    	$this->match(self::T__5);
				    	$this->setState(208);
				    	$this->recursiveExpr(0);
				    	$this->setState(209);
				    	$this->match(self::T__6);
				    	break;

				    case self::INT:
				    	$localContext = new Context\IntContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(211);
				    	$this->match(self::INT);
				    	break;

				    case self::FLOAT:
				    	$localContext = new Context\FloatContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(212);
				    	$this->match(self::FLOAT);
				    	break;

				    case self::BOOL:
				    	$localContext = new Context\BoolContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(213);
				    	$this->match(self::BOOL);
				    	break;

				    case self::STRING:
				    	$localContext = new Context\StringContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(214);
				    	$this->match(self::STRING);
				    	break;

				    case self::RUNE:
				    	$localContext = new Context\RuneContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(215);
				    	$this->match(self::RUNE);
				    	break;

				    case self::ID:
				    	$localContext = new Context\IdContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(216);
				    	$this->match(self::ID);
				    	break;

				    case self::T__7:
				    case self::T__34:
				    case self::T__40:
				    case self::T__41:
				    case self::T__42:
				    case self::T__43:
				    case self::T__44:
				    	$localContext = new Context\ArrayLiteralExprContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(218);
				    	$this->errorHandler->sync($this);
				    	$_la = $this->input->LA(1);

				    	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 68204080660480) !== 0)) {
				    		$this->setState(217);
				    		$this->type();
				    	}
				    	$this->setState(220);
				    	$this->match(self::T__7);
				    	$this->setState(222);
				    	$this->errorHandler->sync($this);
				    	$_la = $this->input->LA(1);

				    	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434972242240) !== 0)) {
				    		$this->setState(221);
				    		$this->expList();
				    	}
				    	$this->setState(224);
				    	$this->match(self::T__8);
				    	break;

				default:
					throw new NoViableAltException($this);
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(257);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(255);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 30, $this->ctx)) {
							case 1:
							    $localContext = new Context\MulDivModContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(227);

							    if (!($this->precpred($this->ctx, 15))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 15)");
							    }
							    $this->setState(228);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 50333696) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(229);
							    $this->recursiveExpr(16);
							break;

							case 2:
							    $localContext = new Context\AddSubContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(230);

							    if (!($this->precpred($this->ctx, 14))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 14)");
							    }
							    $this->setState(231);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!($_la === self::T__22 || $_la === self::T__25)) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(232);
							    $this->recursiveExpr(15);
							break;

							case 3:
							    $localContext = new Context\RelationalContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(233);

							    if (!($this->precpred($this->ctx, 13))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 13)");
							    }
							    $this->setState(234);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 2013265920) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(235);
							    $this->recursiveExpr(14);
							break;

							case 4:
							    $localContext = new Context\EqualityContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(236);

							    if (!($this->precpred($this->ctx, 12))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 12)");
							    }
							    $this->setState(237);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!($_la === self::T__30 || $_la === self::T__31)) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(238);
							    $this->recursiveExpr(13);
							break;

							case 5:
							    $localContext = new Context\AndContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(239);

							    if (!($this->precpred($this->ctx, 11))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 11)");
							    }
							    $this->setState(240);
							    $localContext->op = $this->match(self::T__32);
							    $this->setState(241);
							    $this->recursiveExpr(12);
							break;

							case 6:
							    $localContext = new Context\OrContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(242);

							    if (!($this->precpred($this->ctx, 10))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 10)");
							    }
							    $this->setState(243);
							    $localContext->op = $this->match(self::T__33);
							    $this->setState(244);
							    $this->recursiveExpr(11);
							break;

							case 7:
							    $localContext = new Context\AssignContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(245);

							    if (!($this->precpred($this->ctx, 9))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 9)");
							    }
							    $this->setState(246);
							    $this->asgnOp();
							    $this->setState(247);
							    $this->recursiveExpr(9);
							break;

							case 8:
							    $localContext = new Context\CalleeContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(249);

							    if (!($this->precpred($this->ctx, 16))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 16)");
							    }
							    $this->setState(251); 
							    $this->errorHandler->sync($this);

							    $alt = 1;

							    do {
							    	switch ($alt) {
							    	case 1:
							    		$this->setState(250);
							    		$this->call();
							    		break;
							    	default:
							    		throw new NoViableAltException($this);
							    	}

							    	$this->setState(253); 
							    	$this->errorHandler->sync($this);

							    	$alt = $this->getInterpreter()->adaptivePredict($this->input, 29, $this->ctx);
							    } while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER);
							break;
						} 
					}

					$this->setState(259);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function call(): Context\CallContext
		{
		    $localContext = new Context\CallContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_call);

		    try {
		        $this->setState(269);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__5:
		            	$localContext = new Context\FuncCallContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(260);
		            	$this->match(self::T__5);
		            	$this->setState(262);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4501434972242240) !== 0)) {
		            		$this->setState(261);
		            		$this->expList();
		            	}
		            	$this->setState(264);
		            	$this->match(self::T__6);
		            	break;

		            case self::T__34:
		            	$localContext = new Context\ArrayAccessContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(265);
		            	$this->match(self::T__34);
		            	$this->setState(266);
		            	$this->recursiveExpr(0);
		            	$this->setState(267);
		            	$this->match(self::T__35);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expList(): Context\ExpListContext
		{
		    $localContext = new Context\ExpListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_expList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(271);
		        $this->recursiveExpr(0);
		        $this->setState(276);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::T__1) {
		        	$this->setState(272);
		        	$this->match(self::T__1);
		        	$this->setState(273);
		        	$this->recursiveExpr(0);
		        	$this->setState(278);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function asgnOp(): Context\AsgnOpContext
		{
		    $localContext = new Context\AsgnOpContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 24, self::RULE_asgnOp);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(279);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 2061584302088) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function primitive(): Context\PrimitiveContext
		{
		    $localContext = new Context\PrimitiveContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 26, self::RULE_primitive);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(281);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 68169720922112) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function type(): Context\TypeContext
		{
		    $localContext = new Context\TypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 28, self::RULE_type);

		    try {
		        $this->setState(294);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::T__40:
		            case self::T__41:
		            case self::T__42:
		            case self::T__43:
		            case self::T__44:
		            	$localContext = new Context\PrimitiveTypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(283);
		            	$this->primitive();
		            	break;

		            case self::T__34:
		            	$localContext = new Context\ArrayTypeAltContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(288); 
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	do {
		            		$this->setState(284);
		            		$this->match(self::T__34);
		            		$this->setState(285);
		            		$this->recursiveExpr(0);
		            		$this->setState(286);
		            		$this->match(self::T__35);
		            		$this->setState(290); 
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	} while ($_la === self::T__34);
		            	$this->setState(292);
		            	$this->primitive();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		public function sempred(?RuleContext $localContext, int $ruleIndex, int $predicateIndex): bool
		{
			switch ($ruleIndex) {
					case 9:
						return $this->sempredExpr($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredExpr(?Context\ExprContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 15);

			    case 1:
			        return $this->precpred($this->ctx, 14);

			    case 2:
			        return $this->precpred($this->ctx, 13);

			    case 3:
			        return $this->precpred($this->ctx, 12);

			    case 4:
			        return $this->precpred($this->ctx, 11);

			    case 5:
			        return $this->precpred($this->ctx, 10);

			    case 6:
			        return $this->precpred($this->ctx, 9);

			    case 7:
			        return $this->precpred($this->ctx, 16);
			}

			return true;
		}
	}
}

namespace Context {
	use Antlr\Antlr4\Runtime\ParserRuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;
	use Antlr\Antlr4\Runtime\Tree\TerminalNode;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;
	use GolampiParser;
	use GolampiVisitor;

	class StartContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_start;
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EOF, 0);
	    }

	    /**
	     * @return array<DeclContext>|DeclContext|null
	     */
	    public function decl(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(DeclContext::class);
	    	}

	        return $this->getTypedRuleContext(DeclContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStart($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class DeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_decl;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class VarDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitVarDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ConstDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitConstDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class FuncDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function paramList(): ?ParamListContext
	    {
	    	return $this->getTypedRuleContext(ParamListContext::class, 0);
	    }

	    public function returnTypeList(): ?ReturnTypeListContext
	    {
	    	return $this->getTypedRuleContext(ReturnTypeListContext::class, 0);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ShortVarDclContext extends DeclContext
	{
		public function __construct(DeclContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitShortVarDcl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class InstContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_inst;
	    }

	    public function decl(): ?DeclContext
	    {
	    	return $this->getTypedRuleContext(DeclContext::class, 0);
	    }

	    public function stmt(): ?StmtContext
	    {
	    	return $this->getTypedRuleContext(StmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_paramList;
	    }

	    /**
	     * @return array<ParamContext>|ParamContext|null
	     */
	    public function param(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ParamContext::class);
	    	}

	        return $this->getTypedRuleContext(ParamContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParamList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_param;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class RefParamContext extends ParamContext
	{
		public function __construct(ParamContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRefParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ValueParamContext extends ParamContext
	{
		public function __construct(ParamContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitValueParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ReturnTypeListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_returnTypeList;
	    }

	    /**
	     * @return array<TypeContext>|TypeContext|null
	     */
	    public function type(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(TypeContext::class);
	    	}

	        return $this->getTypedRuleContext(TypeContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnTypeList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class StmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_stmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ContinueStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitContinueStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SwitchStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<CaseContext>|CaseContext|null
	     */
	    public function case(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CaseContext::class);
	    	}

	        return $this->getTypedRuleContext(CaseContext::class, $index);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IfStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BreakStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBreakStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BlockStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBlockStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function stmt(): ?StmtContext
	    {
	    	return $this->getTypedRuleContext(StmtContext::class, 0);
	    }

	    public function forInit(): ?ForInitContext
	    {
	    	return $this->getTypedRuleContext(ForInitContext::class, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ReturnStmtContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expList(): ?ExpListContext
	    {
	    	return $this->getTypedRuleContext(ExpListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForInitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forInit;
	    }

	    public function decl(): ?DeclContext
	    {
	    	return $this->getTypedRuleContext(DeclContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInit($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CaseContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_case;
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    /**
	     * @return array<InstContext>|InstContext|null
	     */
	    public function inst(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstContext::class);
	    	}

	        return $this->getTypedRuleContext(InstContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCase($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExprContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expr;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class CalleeContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<CallContext>|CallContext|null
	     */
	    public function call(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CallContext::class);
	    	}

	        return $this->getTypedRuleContext(CallContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallee($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class OrContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitOr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AddSubContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAddSub($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ParensContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParens($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RelationalContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRelational($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StringContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STRING(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STRING, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitString($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IntContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function INT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class FloatContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FLOAT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FLOAT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFloat($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class MulDivModContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMulDivMod($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BoolContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BOOL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BOOL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBool($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AndContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAnd($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayLiteralExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function expList(): ?ExpListContext
	    {
	    	return $this->getTypedRuleContext(ExpListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLiteralExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AssignContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function asgnOp(): ?AsgnOpContext
	    {
	    	return $this->getTypedRuleContext(AsgnOpContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class NegateContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitNegate($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IdContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitId($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class EqualityContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitEquality($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RuneContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RUNE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RUNE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRune($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CallContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_call;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class FuncCallContext extends CallContext
	{
		public function __construct(CallContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expList(): ?ExpListContext
	    {
	    	return $this->getTypedRuleContext(ExpListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncCall($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayAccessContext extends CallContext
	{
		public function __construct(CallContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayAccess($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExpListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expList;
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExpList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AsgnOpContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_asgnOp;
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAsgnOp($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrimitiveContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_primitive;
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrimitive($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_type;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ArrayTypeAltContext extends TypeContext
	{
		public function __construct(TypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primitive(): ?PrimitiveContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveContext::class, 0);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayTypeAlt($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PrimitiveTypeContext extends TypeContext
	{
		public function __construct(TypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primitive(): ?PrimitiveContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrimitiveType($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 
}